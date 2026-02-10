<?php
//------>Classes 2 Polimorphysm ex<------//

class Employee extends Person {             // extends based on this Person claa above => Inheritance
    public function __construct(
        public string $name, 
        public int $age,
        public string $position
        ) {}

        public function introduce(): string{
        return parent:: introduce() . " I work as a {$this->position}.";
        }
}

$people = [
new Employee("Jerry", 45, "Manager"),
new Person("Test", 35)
];

function introduce(Person $person) {
    echo $person->introduce() . "\n";
}

foreach($people as $person) {
    introduce($person);
}
