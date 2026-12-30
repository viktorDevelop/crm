<?php
namespace crm\core;

class TemplateParser
{
    public function parse(string $template, array $data, array $global = []): string
    {
        // Сначала repeat-блоки (используют $data как список)
        $template = $this->parseRepeats($template, $data);
        // Поля верхнего уровня — из $global, с fallback на $data
        $template = $this->replaceFields($template, array_merge($data, $global));
        return $template;
    }

    private function parseRepeats(string $template, array $data): string
    {
        $pattern = '/#repeat#(.*?)#end_repeat#/s';

        do {
            $prev = $template;
            $template = preg_replace_callback($pattern, function ($matches) use ($data) {
                $inner = $matches[1];
                $items = $this->resolveRepeatItems($data);
                $result = '';

                foreach ($items as $item) {
                    if (!is_array($item)) {
                        continue;
                    }
                    $chunk = $this->replaceFields($inner, $item);
                    $chunk = $this->parseRepeats($chunk, $item);
                    $result .= $chunk;
                }

                return $result;
            }, $template);
        } while ($template !== $prev);

        return $template;
    }

    private function resolveRepeatItems(array $data): array
    {
        if ($this->isList($data)) {
            return $data;
        }
        return [$data];
    }

    private function replaceFields(string $template, array $data): string
    {
        return preg_replace_callback('/#field_([a-zA-Z0-9_]+)#/', function ($matches) use ($data) {
            $key = $matches[1];
            if (array_key_exists($key, $data)) {
                $value = $data[$key];
                return is_string($value)
                    ? htmlspecialchars($value, ENT_QUOTES, 'UTF-8')
                    : (string)$value;
            }
            return $matches[0];
        }, $template);
    }

    private function isList(array $arr): bool
    {
        if ($arr === []) {
            return false;
        }
        return array_keys($arr) === range(0, count($arr) - 1);
    }
}