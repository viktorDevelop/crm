<?php
namespace crm\core;

/**
 * @method all()
 * @method one()
 * @method  find(array $cond = [], string $logic = 'AND')
 */
abstract class PrototypeModel
{
    public function __call(string $name, array $arguments)
    {
        $orm = new OrmDataBase($this->getTable());
        $res =  $orm->$name($arguments);
        return $res;
    }

    abstract protected function getTable():string;
}
