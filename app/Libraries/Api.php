<?php

function api_format($success = false, $message = [], $data = [], $pagination = [], $meta = [])
{
    $errorData = [];
    foreach ($message as $key => $value) {
        $errorData[$key] = $value[0] ?? $value;
    }

    return [
        'success' => (bool) $success,
        'message' => (array) $message,
        'data' => (array) $data,
        'pagination' => (array) $pagination,
        'meta' => (array) $meta,
    ];
}

function api_pagination($datas)
{
    foreach ($datas['links'] as $key => $value) {
        $url = str_replace(url()->current(), "", $value['url']);
        $datas['links'][$key] = [
            'url' => $url,
            'label' => $value['label'],
            'active' => $value['active'],
        ];
    }

    return [
        'data' => $datas['data'],
        'links' => $datas['links'],
    ];
}

function api_perpage(int $count)
{
    return $count > 0 ? $count : 15;
}

function api_page(int $page)
{
    return $page > 0 ? $page : 1;
}
