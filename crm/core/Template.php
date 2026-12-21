<?php
namespace crm\core;

use crm\models\AriaSection;

class Template
{
    private View $view;
    private string $tmpName = '';
    private array $aria_section;

    public function __construct($tmpName)
    {
        $this->tmpName = $tmpName;
        $this->view = View::getInstance();

    }



    public function setView(string $lable,string | array $view)
    {
        $this->view->{$lable} = $view;
    }



    public function show()
    {

        echo $this->view->render($this->tmpName);
    }
}