INSERT INTO bitrix.component_params (id, page_id, lable, request_param, is_catalog, object, params, code, view) VALUES (4, 2, 'slider', null, 0, 'listItemsComponent', '[{}]', null, null);
INSERT INTO bitrix.component_params (id, page_id, lable, request_param, is_catalog, object, params, code, view) VALUES (5, 2, 'content', null, 1, 'listItemsComponent', '[{"model":"category.getCategoryList"}]', null, '<h1>
    list posts #field_title_h1#
</h1>
<ul>
    #repeat#
    <li>
        <p>#field_preview#</p>
        <a href="#field_detail_url#">#field_title#</a>
    </li>
    #end_repeat#

</ul>

');
INSERT INTO bitrix.component_params (id, page_id, lable, request_param, is_catalog, object, params, code, view) VALUES (6, 2, 'content', 'category_code', 1, 'listItemsComponent', '''params''=>''[{"model":"posts.getPost"}]''', null, null);
INSERT INTO bitrix.component_params (id, page_id, lable, request_param, is_catalog, object, params, code, view) VALUES (7, 2, 'content', 'post_code', 1, 'ItemComponent', '[{}]', null, null);
