<?php
declare(strict_types=1);
// Nana-Nhyira Ennepa Owusu(22475359)
// Sub-question 1
class StudentRecord{
// Sub-question 2
    private array $scores = [];
    function __construct(public readonly string $studentId,private string $name){
        if(!preg_match('/^\d{8}$/',$this->studentId)){
            throw new \InvalidArgumentException('Student ID must be exactly 8 digits');
        }
        if(!$this->setName($name)){
            throw new \InvalidArgumentException('Student name cannot be empty');
        }
    }

// Sub-question 3
    public function setName(string $name): bool
    {
        $trimmedName = trim($name);
        if($trimmedName === ''){
            return false;
        }
        $this->name = $trimmedName;
        return true;
    }

    public function getName(): string{
        return $this->name;
    }
// Sub-question 4
    public function addScore(string $courseCode,float $score): bool{
        if(!preg_match('/^[A-Z]{4} \d{3}$/',$courseCode)){
            return false;
        }
        if($score < 0 || $score > 100){
            return false;
        }
        if(array_key_exists($courseCode,$this->scores)){
            return false;
        }
        $this->scores[] = $score;
        return true;
}

// Sub-question 5
public function getScore(string $courseCode): ?float{
        return $this->scores[$courseCode] ?? null;
}
public function getCourseCount(): int{
        return count($this->scores);
}
public function getAverage(): float{
        $count = count($this->scores);
        if($count === 0){
            return 0.0;
        }
        return round(array_sum($this->scores)/$count,2);
}

// Sub-question 6
public function getGrade(string $courseCode): string{
    if(!array_key_exists($courseCode,$this->scores)){
        return 'N/A';
    }
    $points = (int) floor($this->scores[$courseCode]);

    return match(true){
        $points>= 80 => 'A',
        $points>= 75 => 'B+',
        $points>= 70 => 'B',
        $points>= 65 => 'C+',
        $points>= 60 => 'C',
        $points>= 55 => 'D+',
        $points>= 50 => 'D',
        $points>= 45 => 'E',
        default => 'F',
    };
}
}




