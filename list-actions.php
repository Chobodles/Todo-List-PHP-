<?php

function addItem($name) {
    $list = listItems();
    $list[] = ['id' => uniqid(), 'name' => $name, 'completed' => false];
    setcookie('todolist', json_encode($list), 0, '/');
}

function deleteItem($id) {
    $list = array_values(array_filter(listItems(), fn($i) => $i['id'] !== $id));
    setcookie('todolist', json_encode($list), 0, '/');
}

function listItems() {
    return isset($_COOKIE['todolist']) ? json_decode($_COOKIE['todolist'], true) : [];
}
