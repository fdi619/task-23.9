<?php
abstract class Vehicle {
    protected string $name;
    protected int $speed;
    public function __construct(string $name, int $speed)
    {
        $this->name = $name;
        $this->speed = $speed;
    }
    // общие методы для всех
    public function moveForward (): void 
    {
        echo "{$this->name} едет вперед со скоростью {$this->speed} км/ч\n";
    }
    public function moveBack(): void 
    {
        echo "{$this->name} сдаёт назад, будь внимателен! \n";
    }
    //метод который заполняют потомки
    abstract public function UseAbility(): void;
}
// Интерфейсы для раззных машин
interface NitroBust {
    public function activateNitro(): void;
}
interface BucketOperated {
    public function bucketMove(): void;
}
interface TankFire {
    public function fireFromTank(): void;
}
interface RingBell {
    public function dinDon(): void;
}
interface RainDry {
    public function dryWindow (): void;
}
// начнём с машины
class Car extends Vehicle implements NitroBust, RingBell, RainDry {
    public function UseAbility(): void
    {
        $this->activateNitro();
        $this->dinDon();
        $this->dryWindow();
    }
    #[Override]
    public function activateNitro(): void
    {
        echo "{$this->name} закись азота активирована! Полетели!\n";
    }
    #[Override]
    public function dinDon(): void
    {
        echo "{$this->name} сигналит тебе: БИП! БИП!\n";
    }
    #[Override]
    public function dryWindow(): void
    {
        echo "{$this->name} включила дворники\n";
    }
}
//Бульдозер
class Buldozer extends Vehicle implements BucketOperated, RingBell {
    public function UseAbility():void 
    {
        $this->bucketMove();
        $this->dinDon();
    }
    #[Override]
    public function bucketMove(): void
    {
      echo "{$this->name} поднял ковш, будь осторожен\n"  ;
    }
    #[Override]
    public function dinDon(): void
    {
        echo "{$this->name} сигналит тебе: БИП! БИП!\n";
    }
}
//Танк
class Tank extends Vehicle implements TankFire {
    #[Override]
    public function UseAbility(): void
    {
        $this->fireFromTank();
    }
    #[Override]
    public function fireFromTank(): void
    {
        echo "{$this->name} Совершил выстрел!\n";
    }
}
//принимающая полиморфная функция
function drive (Vehicle $vehicle):void
{
$vehicle->moveForward();
$vehicle->moveBack();
$vehicle->UseAbility();
}

drive(new Car('Жигули', 180));
drive(new Buldozer('CAT', 60));
drive(new Tank('T80',150));