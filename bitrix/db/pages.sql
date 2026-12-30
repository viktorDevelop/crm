INSERT INTO bitrix.pages (id, title, template_id, content, rule, code, content_area) VALUES (1, 'about', 1, 'тут просто контент about', null, null, null);
INSERT INTO bitrix.pages (id, title, template_id, content, rule, code, content_area) VALUES (2, 'blog', 1, '<h1>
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

', 'category_code=$2&post_code=$3', 'blog', null);
