<?php

namespace crm\core;

class Request
{
    protected array $arParams = [];
    public function __construct(array $arParams = [])
    {

        $this->arParams = $arParams;
    }

    public function getUrlParams(string $name = '',string $default = '')
    {
        if (!$name) return $this->arParams;

        $res =   $this->arParams[$name] ?? false;
        if (!$res && !$default ) return  $default;

    }

    public function getParams($name = '',$default = '')
    {
        if ($name)
            return $_GET[$name] ?? $default;
        return $_GET;
    }

    public function inputData(string $key = '')
    {
        $post = file_get_contents('php://input');
        $arPost = json_decode($post,true);

        if (empty($key))
            return $arPost;
        if ($arPost && $key && key_exists($key,$arPost))
            return $arPost[$key];
        else
            return null;
    }

    public function getFormData($key='')
    {
        $arPost = [];
        $arPost = $_POST;

        if (empty($key))
            return $arPost;
        if ($arPost && $key && key_exists($key,$arPost))
            return $arPost[$key];
        else
            return null;
    }


}