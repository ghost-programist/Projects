<?php

class Book{

    private int $maxQuantity;

    public function __construct(
        public string $title,
        private string $autor,
        private int $year,
        private int $price,
        private int $quantity
        
        
    ){
         $this->maxQuantity = $quantity;
    }


    public function opis(): void {
        echo "Книга {$this->title} от автора {$this->autor} написана в {$this->year} году и стоит {$this->price}";
}

    public function getQuantity(): int {
    return $this->quantity;
}

    public function takeCopy(): bool {
        if ($this->quantity > 0) {
                $this->quantity -= 1;
                return true;
            }else {
                return false;
            }
}

    public function returnCopy(): bool{
        if ($this->quantity < $this->maxQuantity) {
                $this->quantity++;
                return true;
            } else {
                return false;
            }
}
}

?>