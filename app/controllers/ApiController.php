<?php
class ApiController extends Controller
{
    public function products(): void
    {
        if (isset($_GET['brand']) && !is_string($_GET['brand'])) {
            $this->json(['error'=>'Укажите один бренд'], 400);
            return;
        }
        $this->json((new Product())->getAll(field($_GET, 'brand')));
    }
}
