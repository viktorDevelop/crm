<?php
include $_SERVER['DOCUMENT_ROOT'].'/init.php';



//$ariaSection = new \crm\models\AriaSection();
//$r = $ariaSection->find(['sort'=>1,'name'=>'header'],'OR');


interface IRestController
{
    public function getList();
    public function getItem();
    public function getAdd();
    public function getEdite();
    public function getDelete();
}

interface IPageController
{
    public function execute();
    public function render();
    public function init();
}

abstract class ModulePrototype
{
    protected \crm\core\Request $request;
    protected $viewData = [];
    protected array $setting;

    public function __construct(\crm\core\Request $request,array $setting = [])
    {
        $this->setting = $setting;
        $this->request = $request;
    }
}

class ListItemsComponent
{
    public function execute()
    {
        return 'ListItemsComponent';
    }
}

class ItemComponent
{

}


class CatalogModule extends ModulePrototype
{

    public function execute()
    {
//        send2Log($this->request->getUrlParams());
//        send2Log( $this->setting );
        return 'content CatalogModule';
    }


}

class SliderModule extends ModulePrototype
{
    public function execute()
    {
        return 'content SliderModule';
    }
}

class ApplicationController
{
    public static function run()
    {
        $uri = $_SERVER['REQUEST_URI'];

        $pattern = '#^/([a-z-]+)(?:/(.+?))?/?$#i';
//        $rules = "section_code=$2&post_code=$3&test=$4";

        if (preg_match($pattern, $uri, $m)) {
            $self_section = $m[1] ?? '';
            $rest    = trim($m[2] ?? '', '/');



            $page = new \crm\models\Pages();
            $page->find(['title'=>$self_section]);
            $res = $page->one() ?: [];
            $pageId = $res['id'] ?? null;

            if (empty($res))
            {
                http_response_code(404);
                $template = new \crm\core\Template('blog');
                $template->setView('title','error 404');
                $template->setView('content', \crm\core\View::getInstance()->render('blog/404'));
                $template->show();
            }

            $aRule = explode('&',$res['rule']);
            $sub = "(?:/([^/]+))?";                          // каждый сегмент — отдельная группа
            $sub_pattern = array_fill(0,count($aRule),$sub); // $2, $3, $4, ...
            $sub_pattern = implode('',$sub_pattern);
            $full_pattern = '#^/([a-z-]+)' . $sub_pattern . '/?$#i';
            $par = self::getUrlParams($full_pattern,$res['rule'],$uri);
            send2Log($par);
            $template = new \crm\core\Template('blog');
//            LoaderComponents::initComponents($pageId,$template,$request);
            $template->setView('content', $res['content'] ?? '');
            $template->show();

        }

    }

    public  static function getUrlParams($pattern,$rules,$uri)
    {
//        $rules = "section_code=$2&post_code=$3&test=$4";
        $query = preg_replace($pattern, $rules, $uri);
        parse_str($query, $params);
        return $params;
    }



}

class LoaderComponents
{
    public static function initComponents(?string $pageId,\crm\core\Template $template,\crm\core\Request $request)
    {
        $components = new \crm\models\ComponentParams();
        if ($pageId)
        {
            $components->find(['page_id'=>intval($pageId)]);
            $arComponents = $components->all();
//            send2Log($arComponents);
//            foreach ($arComponents as $k=> $component)
//            {
//                $s =    $component['object'];
//                $o = new $s($request,json_decode($component['setting']));
//                $template->setView($component['object'],   $o->execute() );
//            }
        }


    }
}


ApplicationController::run();
//ApplicationController::urtest();

class PageController
{
    public function __construct(\crm\core\Request $request)
    {
        send2Log($request->getUrlParams());
    }

    public function getCurrentState()
    {

    }
}