<?php

// Определение интерфейсов
interface LeadInterface {
    public function leadTeam();
}

interface ApplicationCreatorInterface {
    public function developApplication();
}

interface WebinarSpeakerInterface {
    public function giveWebinar();
}

// Базовый класс Сотрудник
abstract class Employee {
    protected $firstName;
    protected $lastName;
    protected $salary;

    public function __construct($firstName, $lastName, $salary) {
        $this->firstName = $firstName;
        $this->lastName = $lastName;
        $this->salary = $salary;
    }

    abstract public function getJobDetails();

    public function getFullName() {
        return $this->lastName . ' ' . $this->firstName;
    }

    public function getSalary() {
        return $this->salary;
    }
}

// Класс Директор
class Director extends Employee implements LeadInterface {
    private $department;

    public function __construct($firstName, $lastName, $salary, $department) {
        parent::__construct($firstName, $lastName, $salary);
        $this->department = $department;
    }

    public function leadTeam() {
        return "Руководит отделом " . $this->department;
    }

    public function getJobDetails() {
        return "позиция: директор, " . $this->leadTeam();
    }
}

// Класс Менеджер
class Manager extends Employee implements LeadInterface, WebinarSpeakerInterface {
    public function leadTeam() {
        return "Управляет проектами и командой.";
    }

    public function giveWebinar() {
        return "Проводит вебинары на тему управления проектами.";
    }

    public function getJobDetails() {
        return "позиция: менеджер, " . $this->leadTeam();
    }
}

// Класс Программист
class Programmer extends Employee implements ApplicationCreatorInterface {
    public function developApplication() {
        return "Пишет код для приложений.";
    }

    public function getJobDetails() {
        return "позиция: программист, " . $this->developApplication();
    }
}

// Класс Тестировщик
class Tester extends Employee implements ApplicationCreatorInterface, WebinarSpeakerInterface {
    public function developApplication() {
        return "Разрабатывает и запускает тесты для приложений.";
    }

    public function giveWebinar() {
        return "Проводит вебинары по тестированию приложений.";
    }

    public function getJobDetails() {
        return "позиция: тестировщик, " . $this->developApplication();
    }
}

$employees = [
    new Director("Иван", "Иванов", 100000, "IT"),
    new Manager("Сергей", "Сергеев", 80000),
    new Programmer("Алексей", "Алексеев", 60000),
    new Tester("Мария", "Мариева", 50000)
];

$totalSalary = 0;
$employeeCount = count($employees);

foreach ($employees as $employee) {
    echo $employee->getFullName() . ", " . $employee->getJobDetails() . ", зарплата: " . $employee->getSalary() . " попугаев.\n";
    $totalSalary += $employee->getSalary();
}

echo "Общее количество сотрудников: $employeeCount.\n";
echo "Общая сумма зарплат: $totalSalary попугаев.\n";
?>