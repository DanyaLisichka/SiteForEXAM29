<?php
class ApiController extends Controller
{
    public function places(): void
    {
        $type = field($_GET, 'type');
        if (isset($_GET['type']) && (!is_string($_GET['type']) || ($type !== '' && !in_array($type, Workspace::TYPES, true)))) {
            $this->json(['error'=>'Неизвестный тип места'], 400);
            return;
        }
        $this->json((new Workspace('places'))->rows($type));
    }
}
