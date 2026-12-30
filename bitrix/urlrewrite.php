<?php
include $_SERVER['DOCUMENT_ROOT'].'/init.php';


$page = new \crm\models\Pages();

$page->find(['code'=>'blog']);
$res = $page->one();

$idPage = $res['id'] ?? null;

$components = new \crm\models\ComponentParams();
$components->find(['page_id'=>$idPage]);
$arComponents = $components->all();

//send2Log($arComponents);

//$data = [
//  [
//      'title'=>'post title',
//      'detail_url'=>'/blog/html',
//      'preview'=>'preview text',
//  ],
//    [
//        'title'=>'post title bitrix',
//        'detail_url'=>'/blog/bitrix',
//        'preview'=>'preview text bitrix',
//    ]
//];
//$global = [
//    'title_h1' => 'Список постов'
//];

//$parser = new \crm\core\TemplateParser();
//echo $parser->parse($res['content'], $data,$global);

//send2Log($res);

$request = new \crm\core\Request([
    'category_code'=>'',
    'post_code'=>''
]);

abstract class ComponentPrototype
{

    public function __construct(array $component,\crm\core\Request $request)
    {

        $request_param = (string)$component['request_param'];

        if ($component['is_catalog'] && $request->getUrlParams($request_param,'') == $component['request_param'])
        {
            $parser = new \crm\core\TemplateParser();
            $global = [
                 'title_h1' => 'Список постов'
            ];
            $this->content =  $parser->parse($component['view'], $this->data ?? [],$global);
            send2Log($component);
        }else{

        }
    }

    abstract function dataView();


}
class listItemsComponent extends ComponentPrototype
{

    public function execute()
    {

    }

    function dataView()
    {
        // TODO: Implement dataView() method.
    }
}
foreach ($arComponents as $k=>$component)
{
    $ob_name = $component['object'];
    $arComponents[$k]['content_component'] = (new $ob_name($component,$request))->execute();
}

send2Log($arComponents);

class ItemComponent extends ComponentPrototype
{


    public function execute()
    {

    }

    function dataView()
    {
        // TODO: Implement dataView() method.
    }
}
$pageTable = [
    [
        'id'=>1,
        'title'=>"blog",
        'code'=>"blog",
        'content_area'=>'slider,content',
        'rule'=>'category_code=$2&post_code=$3',
        'components'=>[
           [
               'page_id'=>1,
               'lable'=>'slider',
               'request'=>'',
               'catalog'=>false,
               'object'=>Slider::class,
               'params'=>'[{}]',
               'view'=>''
           ],
            [
                'page_id'=>1,
                'request'=>'',
                'catalog'=>true,
                'lable'=>'content',
                'object'=>listItems::class,
                'params'=>'[{"model":"category.getCategoryList"}]',
                'view'=>''
            ],
            [
                'page_id'=>1,
                'request'=>'category_code',
                'catalog'=>true,
                'lable'=>'content',
                'object'=>listItems::class,
                'params'=>'[{"model":"posts.getPosts"}]',
                'view'=>''
            ],
            [
                'page_id'=>1,
                'request'=>'post_code',
                'catalog'=>true,
                'lable'=>'content',
                'object'=>ItemComponent::class,
                'params'=>'[{"model":"posts.getPost"}]',
                'view'=>''
            ],

            [
                'page_id'=>0,
                'request'=>'',
                'catalog'=>false,
                'lable'=>'header',
                'object'=>listItems::class,
                'params'=>'[{"model":"property_template.get"}]',
                'view'=>''
            ],

        ],
        'template'=>[
            'name'=>'blog',
            'template_area'=>'header,content_area,footer',

        ]
    ]
];


//\crm\core\Router::run();
// page > components
