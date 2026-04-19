<?php

function addItem($item)
{
    $newItem = [
        'id'        => uniqid(),
        'name'      => $item,
        'completed' => false
    ];

    $list   = listItems();
    $list[] = $newItem;

    // ✅ Fix: pass path '/' so the cookie is readable site-wide
    setcookie('todolist', json_encode($list), 0, '/');
}

function deleteItem($id)
{
    $list = listItems();
    $list = array_values(array_filter($list, function ($item) use ($id) {
        return $item['id'] !== $id;
    }));

    // ✅ Fix: path '/' here too for consistency
    setcookie('todolist', json_encode($list), 0, '/');
}

function listItems()
{
    if (isset($_COOKIE['todolist'])) {
        return json_decode($_COOKIE['todolist'], true) ?? [];
    }

    return [
        [
            'id'        => 'item-1',
            'name'      => 'Example item',
            'completed' => false
        ],
        [
            'id'        => 'item-2',
            'name'      => 'Another example item',
            'completed' => true
        ]
    ];
}
