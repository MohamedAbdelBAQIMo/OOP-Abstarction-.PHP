<?php
interface MyShape {
    public function rotate(int $degree): int;
    public function playsound();
}

class Square implements MyShape {
    public function rotate(int $degree): int {
        echo "123";
        return 123;
    }
    public function playsound() {
        echo "Play Sound";
    }
}
?>


