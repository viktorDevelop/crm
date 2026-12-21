<?php
include $_SERVER['DOCUMENT_ROOT'].'/init.php';

$arTemplateTable = [
    [
        'id'=>1,
        'name'=>'blog',
        'path'=>'templates/blog',
        'aria_section'=>[
            'header',
            'top_menu',
            'content',
            'footer',
        ]
    ]
];

$arRoutesTable = [
    [
        'id'=>1,
        'path'=>"blog",
        'type'=>'catalog',
        'rule'=>'category_code=$1&post_code=$2',
        'state'=>[
            'default'=>['object'=>CategoryComponent::class,'setting'=>[]],
            'category_code'=>['object'=>PostsElementsComponent::class,'setting'=>[] ],
            'post_code'=>['object'=>PostElementComponent::class,'setting'=>[] ]
        ]
    ],
    [
        'id'=>2,
        'path'=>"about",
        'type'=>'section',
        'rule'=>'section_code=$1',

        'state'=>[
            'default'=>['object'=>SectionContent::class,'setting'=>[]]
        ]
    ]
];



class PageController
{
    public static function run($arRoutesTable = [])
    {
        $page = new self();
        $uri = $_SERVER['REQUEST_URI'];
        $uri_params = '(?:/([a-z0-9-]+)?)';

        foreach ($arRoutesTable as $k => $route)
        {
            $path = "#^/{$route['path']}/?(.*)$#i";
            if (preg_match($path,$uri))
            {
                parse_str($route['rule'],$u);

                $r = "#^/{$route['path']}/?".implode('/?',array_fill(0,count($u),$uri_params))."/?$#i";
                if(preg_match($r,$uri))
                {
                    $cRule =  preg_replace($r,$route['rule'],$uri);
                    break;
                }
            }
        }

        parse_str($cRule,$requestParams);
        send2Log($route);

    }

    public function parseUrl($path = '')
    {

    }

}

PageController::run($arRoutesTable);
