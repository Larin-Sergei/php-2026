
<?php

class Book
{
    public int $id;
    public string $title;
    public string $author;
    public float $price;
    public int $pubyear;

    public function __construct(
        string $title,
        string $author,
        float $price,
        int $pubyear,
        int $id = 0
    ) {
        $this->id = $id;
        $this->title = $title;
        $this->author = $author;
        $this->price = $price;
        $this->pubyear = $pubyear;
    }
}
