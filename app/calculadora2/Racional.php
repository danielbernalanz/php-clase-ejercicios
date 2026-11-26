<?php

class Racional
{
    private int $num;
    private int $den{
        set{
            if ($value == 0 ){
                throw new Exception("El denominador no puede ser 0");
            }
            $this->den = $value;
        }
    }

    public function __construct(int $num, int $den)
    {
        $this->num = $num;
        $this->den = $den;
    }

    public function __toString()
    {
        return "Racional: " . $this->num . " " . $this->den;
    }

}