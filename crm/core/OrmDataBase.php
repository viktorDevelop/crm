<?php
namespace crm\core;

class OrmDataBase
{
    protected \crm\core\Database $database;
    protected \ReflectionClass $reflectionClass;
    protected array $arFields = [];
    protected $result;

    public function __construct(string $className)
    {
        $this->reflectionClass = new \ReflectionClass($className);
        $this->database = \crm\core\Database::getInstance();
        $this->getField();
    }

    public function getField()
    {
        $props = $this->reflectionClass->getProperties();
        foreach ($props as $k => $prop)
        {
            $this->arFields[] = $prop->name;
        }

    }

    private function camelToSnake(string $name)
    {
        $res = '';
        foreach (str_split($name) as $k=>$value)
        {
            if ($k > 0 && ctype_upper($value))
            {
                $res .= '_';
            }
            $res .= $value;
        }
        return strtolower($res);
    }

    protected function getTableName()
    {
        return $this->camelToSnake($this->reflectionClass->getShortName());
    }

    private function getSql($cond = [], $logic)
    {
        $strField = implode(',',$this->arFields);
        $sql = "SELECT {$strField} FROM ".$this->getTableName();
        if (!empty($cond))
        {
            foreach ($cond as $f=>$val)
            {
                $condWhere[] = "{$f} = :{$f}";
            }

            $sCond = implode(" $logic ",$condWhere);
            $sql .= " WHERE {$sCond}";
        }
        return $sql;
    }

    /**
     * @param array $cond
     * @param $logic
     * @return void
     */
    public function find(array $cond = [], $logic = 'AND')
    {
        $logic = $cond[1] ?? $logic;
        $cond = $cond[0] ?? null;
        $sql = $this->getSql($cond,$logic);
        $odb = $this->database->query($sql);
        foreach ($cond as $f=>$value)
        {
            $odb->setValue($f,$value);
        }
        $odb->execute();
        $this->database =$odb;
    }

    public function all()
    {
        return $this->database->getAll(  \PDO::FETCH_ASSOC);
    }

    public function one()
    {
        return $this->database->getOne(\PDO::FETCH_ASSOC);
    }



}
