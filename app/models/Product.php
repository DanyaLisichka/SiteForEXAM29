<?php
class Product extends Model
{
    protected string $table = 'products';

    private const SELECT = 'SELECT p.id, p.name, p.brand, w.purchased_on, w.duration_months,
        DATE_ADD(w.purchased_on, INTERVAL w.duration_months MONTH) AS expires_on
        FROM products p JOIN warranties w ON w.product_id = p.id';

    public function getAll(string $brand = ''): array
    {
        $filter = $brand === '' ? '' : ' WHERE p.brand = ?';
        $stmt = $this->db->prepare(self::SELECT . $filter . ' ORDER BY expires_on DESC, p.id DESC');
        $stmt->execute($brand === '' ? [] : [$brand]);
        $today = date('Y-m-d');
        return processRows($stmt->fetchAll(), static function (array $row) use ($today) {
            $row['active'] = $row['expires_on'] >= $today;
            return $row;
        });
    }

    public function brands(): array
    {
        return $this->db->query('SELECT DISTINCT brand FROM products ORDER BY brand')->fetchAll(PDO::FETCH_COLUMN);
    }

    public function getById(int $id): ?array
    {
        $stmt = $this->db->prepare(self::SELECT . ' WHERE p.id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function create(array $data): int
    {
        return $this->save(null, $data);
    }

    public function update(int $id, array $data): void
    {
        $this->save($id, $data);
    }

    private function save(?int $id, array $data): int
    {
        $this->db->beginTransaction();
        try {
            $product = [$data['name'], $data['brand']];
            if ($id === null) {
                $this->db->prepare('INSERT INTO products (name, brand) VALUES (?, ?)')->execute($product);
                $id = (int) $this->db->lastInsertId();
                $sql = 'INSERT INTO warranties (purchased_on, duration_months, product_id) VALUES (?, ?, ?)';
            } else {
                $this->db->prepare('UPDATE products SET name=?, brand=? WHERE id=?')->execute([...$product, $id]);
                $sql = 'UPDATE warranties SET purchased_on=?, duration_months=? WHERE product_id=?';
            }
            $this->db->prepare($sql)->execute([$data['purchased_on'], $data['duration_months'], $id]);
            $this->db->commit();
            return $id;
        } catch (Throwable $error) {
            $this->db->rollBack();
            throw $error;
        }
    }
}
