<?php

namespace crm\models;

use crm\core\PrototypeModel;

class ComponentParams extends PrototypeModel
{
    public ?int $id;

    public int $page_id;
    public  string $object;
    public string $lable;
    public string $request_param;
    public int $is_catalog;
    public string $params;
    public string $view;

    protected function getTable(): string
    {
        return  self::class;
    }
}