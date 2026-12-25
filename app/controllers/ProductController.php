<?php
class ProductController extends Controller
{
    public function index(): void
    {
        $model = new Product();
        $brands = $model->brands();
        $brand = isset($_GET['brand']) ? field($_GET, 'brand') : ($_SESSION['brand'] ?? '');
        if (!in_array($brand, $brands, true)) {
            $brand = '';
        }
        $_SESSION['brand'] = $brand;
        $rows = $model->getAll($brand);
        $notice = $_SESSION['notice'] ?? '';
        unset($_SESSION['notice']);
        View::render('products/list', compact('rows', 'brands', 'brand', 'notice'));
    }

    public function form(?string $key = null): void
    {
        $model = new Product();
        $id = $key === null ? null : filter_var($key, FILTER_VALIDATE_INT);
        $data = $id === null
            ? ['name'=>'', 'brand'=>$_SESSION['brand'] ?? '', 'purchased_on'=>date('Y-m-d'), 'duration_months'=>12]
            : ($id ? $model->getById($id) : null);
        if (!$data) {
            http_response_code(404);
            View::render('errors/404');
            return;
        }

        $token = $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
        $errors = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!hash_equals($token, field($_POST, 'csrf'))) {
                http_response_code(403);
                echo 'Сессия истекла. Обновите страницу.';
                return;
            }
            foreach (['name','brand','purchased_on','duration_months'] as $name) {
                $data[$name] = field($_POST, $name);
            }
            foreach (['name'=>120, 'brand'=>60] as $name=>$limit) {
                if ($data[$name] === '' || !mb_check_encoding($data[$name], 'UTF-8') || mb_strlen($data[$name], 'UTF-8') > $limit) {
                    $errors[] = ($name === 'name' ? 'Название' : 'Бренд') . " — от 1 до $limit символов.";
                }
            }
            $day = $data['purchased_on'];
            if (!preg_match('/^[1-9][0-9]{3}-[0-9]{2}-[0-9]{2}$/D', $day)
                || (DateTimeImmutable::createFromFormat('!Y-m-d', $day) ?: null)?->format('Y-m-d') !== $day
                || $day > date('Y-m-d')) {
                $errors[] = 'Укажите существующую дату покупки не позднее сегодняшней.';
            }
            if (!filter_var($data['duration_months'], FILTER_VALIDATE_INT, ['options'=>['min_range'=>1,'max_range'=>120]])) {
                $errors[] = 'Срок гарантии должен составлять от 1 до 120 целых месяцев.';
            }
            if (!$errors) {
                if ($id === null) {
                    $model->create($data);
                } else {
                    $model->update($id, $data);
                }
                $_SESSION['notice'] = 'Сохранено — ' . $data['name'];
                unset($_SESSION['brand']);
                $this->redirect('/products/list');
            }
            http_response_code(422);
        }
        $title = $id ? 'Редактирование товара' : 'Новый товар';
        View::render('products/form', compact('data', 'errors', 'title', 'token'));
    }
}
