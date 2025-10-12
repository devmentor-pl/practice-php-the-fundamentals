<?php

$books = [
    '978-83-7278-000-3' => [
        'author' => 'J.K. Rowling',
        'title' => [
            'en' => 'Harry Potter and the Philosopher\'s Stone',
            'pl' => 'Harry Potter i Kamień Filozoficzny',
        ],
        'translator' => [
            'en' => null,
            'pl' => 'Andrzej Polkowski',
        ],
    ],
    '83-7278-007-2' => [
        'author' => 'J.K. Rowling',
        'title' => [
            'en' => 'Harry Potter and the Chamber of Secrets',
            'pl' => 'Harry Potter i Komnata Tajemnic',
        ],
        'translator' => [
            'en' => null,
            'pl' => 'Andrzej Polkowski',
        ],
    ],
];

function getAuthor($books, $isbn)
{
    if (!isset($books[$isbn])) {
        // Taki ISBN nie istnieje w spisie
        return null;
    }

    $author = $books[$isbn]['author'];
    if ($author) {
        // Zwracam informacje o autorze
        return $author;
    }

    // Brak informacji o autorze
    return false;
}

function getTitle($books, $isbn, $lang)
{
    if (count($books) > 0) {
        if (!isset($books[$isbn])) {
            // Taki ISBN nie istnieje w spisie
            return null;
        } else {
            if (!isset($books[$isbn]['title'])) {
                return 'Brak sekcji tytułów';
            } else {
                if (array_key_exists($lang, $books[$isbn]['title'])) {
                    return $books[$isbn]['title'][$lang];
                } else {
                    return 'Brak tytułu w podanym języku';
                }
            }
        }
    } else {
        return null;
    }
}

function getTranslator($books, $isbn, $lang)
{
    if (count($books) > 0) {
        if (!isset($books[$isbn])) {
            // Taki ISBN nie istnieje w spisie
            return null;
        } else {
            if (!isset($books[$isbn]['translator'])) {
                return 'Brak sekcji tłumaczeń';
            } else {
                if (array_key_exists($lang, $books[$isbn]['translator'])) {
                    if(is_null($books[$isbn]['translator'][$lang])){
                        return 'Brak tłumacza dla podanego języka.';
                    } else{
                        return $books[$isbn]['translator'][$lang];
                    }
                } else {
                    return 'Brak tłumaczeń w tym języku.';
                }
            }
        }
    } else {
        return null;
    }
}


// Testowanie
echo getAuthor($books, '978-83-7278-000-3'); // J.K. Rowling
echo "<br>";
echo var_export(getAuthor($books, '000-00-0000-000-0'), true); // null
echo "<br>";
echo getTitle($books, '978-83-7278-000-3', 'pl'); // Harry Potter i Kamień Filozoficzny
echo "<br>";
echo getTitle($books, '978-83-7278-000-3', 'en'); // Harry Potter and the Philosopher's Stone
echo "<br>";
echo getTranslator($books, '83-7278-007-2', 'pl'); // Andrzej Polkowski
echo "<br>";
echo var_export(getTranslator($books, '83-7278-007-2', 'en'), true); // false
echo "<br>";
echo getTranslator($books,'978-83-7278-000-3','e5');//Brak tłumaczeń w podanym języku.;
echo "<br>";
echo getTranslator($books,'978-83-7278-000-3','en');//Brak tłumacza dla podanego języka.
echo "<br>";
?>