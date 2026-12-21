<?php
namespace crm\core;

class View
{
    private static $instance;

    protected array $data = [];

    protected function __construct()
    {
    }

    public function getComponents()
    {
        return $this->data;
    }

    public static function getInstance():self
    {
        if (!isset(self::$instance))
        {
            $cl = __CLASS__;
            self::$instance = new $cl;
        }

        return self::$instance;
    }

    public function __set(string $name, $value): void
    {
       $this->data[$name] = $value;
    }

    public function __get(string $name)
    {
       return $this->data[$name] ?? null;
    }

    public function render( string $tmp)
    {
        foreach ($this->data as $k => $value)
        {
            $$k = $value;
        }
        $file = $_SERVER['DOCUMENT_ROOT'].'/templates/'.$tmp.'/template.php';
        ob_start();
        include $file;
        $content = ob_get_contents();
        ob_clean();
        return $content;

    }


}