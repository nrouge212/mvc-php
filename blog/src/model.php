<?php

function getPosts() {
    $database = dbConnect();
    $statement = $database->query(
        "select id, title, content, date_format(creation_date, '%d/%m/%Y à %Hh%imin%ss') as french_creation_date from posts order by creation_date desc limit 0, 5"
    );

    $posts = [];
    while (($row = $statement->fetch())) {
        $post = [
            'title' => $row['title'],
            'french_creation_date' => $row['french_creation_date'],
            'content' => $row['content'],
            'identifier' => $row['id'],
        ];
        $posts[] = $post;
    }

    return $posts;
}

function getPost($identifier) {
    $database = dbConnect();
    $statement = $database->prepare(
        "select id, title, content, date_format(creation_date, '%d/%m/%Y à %Hh%imin%ss') as french_creation_date from posts where id = ?"
    );
    $statement->execute([$identifier]);

    $row = $statement->fetch();
    $post = [
        'title' => $row['title'],
        'french_creation_date' => $row['french_creation_date'],
        'content' => $row['content'],
    ];

    return $post;
}

function getComments($identifier) {
    $database = dbConnect();
    $statement = $database->prepare(
        "select id, author, comment, date_format(comment_date, '%d/%m/%Y à %Hh%imin%ss') as french_creation_date from comments where post_id = ? order by comment_date desc"
    );
    $statement->execute([$identifier]);

    $comments = [];
    while (($row = $statement->fetch())) {
        $comment = [
            'author' => $row['author'],
            'french_creation_date' => $row['french_creation_date'],
            'comment' => $row['comment'],
        ];
        $comments[] = $comment;
    }

    return $comments;
}

function dbConnect() {
    try {
        $database = new PDO('mysql:host=localhost;dbname=blog;charset=utf8', 'root', 'root');
        return $database;
    } catch (Exception $e) {
        die('Erreur : ' . $e->getMessage());
    }
}