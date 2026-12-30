<?php
namespace crm\core;

class LoaderComponents
{
    public static function initComponents(?string $pageId,\crm\core\Template $template,\crm\core\Request $request)
    {
        $components = new \crm\models\ComponentParams();
        if ($pageId)
        {
            $components->find(['page_id'=>intval($pageId)]);
            $arComponents = $components->all();
            send2Log($arComponents);
            foreach ($arComponents as $k=> $component)
            {
                $s =    $component['object'];
                $o = new $s($request,json_decode($component['setting']));
                $template->setView($component['object'],   $o->execute() );
            }
        }


    }
}

