<?php

namespace crm\models;

use crm\core\PrototypeModel;

class ComponentParams extends PrototypeModel
{
    public ?int $id;
    public int $aria_section_id;
    public int $page_id;
    public  string $object;
    public string $setting;

    protected function getTable(): string
    {
        return  self::class;
    }
}