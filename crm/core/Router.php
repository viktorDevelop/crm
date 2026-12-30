<?php
namespace crm\core;

class Router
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

            $res = $page->getRoutes($self_section);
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
            $params = self::getUrlParams($full_pattern,$res['rule'],$uri);

            $request = new \crm\core\Request($params);

            send2Log($request->getUrlParams());
//            send2Log($res);
            $template = new \crm\core\Template('blog');
//            LoaderComponents::initComponents($pageId,$template,$request);
            $template->setView('content', $res['content'] ?? '');
            $template->show();

        }

    }

    public  static function getUrlParams($pattern,$rules,$uri)
    {
        $query = preg_replace($pattern, $rules, $uri);
        parse_str($query, $params);
        return $params;
    }



}
