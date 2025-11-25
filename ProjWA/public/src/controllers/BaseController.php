<?php 

abstract class BaseController {
    protected function view($viewName, $data = []){
        extract($data);
        require_once ("src/views/{$viewName}.php");
    }
}
?>