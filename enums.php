<?php

enum DaysOfWeek {
    case Monday;
    case Tuesday;
    case Wednesday; 
    case Thursday;
    case Friday;
    case Saturday;
    case Sunday;

}

$today = DaysOfWeek::Wednesday;

if($today === DaysOfWeek::Wednesday){
    echo "It is Wed!\n";
}

enum Color: string{
    case RED = '#FF0000';
    case GREEN = '#00FF00';
    case BLUE = '#0000FF';
}

echo Color::RED->value;


function isWeekend(DaysOfWeek $day): bool {
    return $day === DaysOfWeek::Saturday || $day === DaysOfWeek::Sunday;
}

echo isWeekend(DaysOfWeek:: Monday) ? 'Yes' : 'No';