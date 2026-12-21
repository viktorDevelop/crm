<?php
namespace crm\models;

use crm\core\PrototypeModel;

class  Pages extends PrototypeModel
{
    public ?int $id;
    public int $template_id;
    public string $content;
    public string $title;
    public string $index_state;
    public string $detail_state;
    public string $rule;
    protected function getTable(): string
    {
       return  self::class;
    }

    public function getRoutes($code)
    {
        if (!$code) return [];

        $this->find(['title'=>$code]);
       return $this->one() ?? [];
    }
}