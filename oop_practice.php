<?php

echo "========== OOP 4 PILLARS PRACTICE ==========\n\n";

// ==========================================
// 1. ENCAPSULATION (Data Hiding)
// ==========================================
echo "--- 1. ENCAPSULATION ---\n";

class BankAccount {
    // Private property: Bahar se direct access nahi ho sakta
    private $balance = 0;

    // Public method: Bahar se sirf isi ke zariye balance check hoga
    public function deposit($amount) {
        if ($amount > 0) {
            $this->balance += $amount;
            echo "Deposited: $amount\n";
        }
    }

    public function getBalance() {
        return "Current Balance: " . $this->balance . "\n";
    }
}

$account = new BankAccount();
$account->deposit(5000);
echo $account->getBalance();
// $account->balance = 10000; // ❌ ERROR: Private property directly change nahi kar sakte!
echo "Data safely hidden hai (Encapsulation).\n\n";


// ==========================================
// 2. INHERITANCE (Code Reusability)
// ==========================================
echo "--- 2. INHERITANCE ---\n";

// Parent Class
class Animal {
    public function eat() {
        echo "Eating food...\n";
    }
}

// Child Class (Inheriting Animal)
class Dog extends Animal {
    public function bark() {
        echo "Woof! Woof!\n";
    }
}

$dog = new Dog();
echo "Dog is doing: ";
$dog->eat(); // Parent se mila
echo "Dog is doing: ";
$dog->bark(); // Apna khud ka
echo "Child class ne parent ki property use ki (Inheritance).\n\n";


// ==========================================
// 3. POLYMORPHISM (Many Forms)
// ==========================================
echo "--- 3. POLYMORPHISM ---\n";

// Ek interface jo sabko follow karna hai
interface Shape {
    public function area();
}

class Circle implements Shape {
    public function area() {
        return "Circle ka Area: " . (3.14 * 5 * 5) . "\n";
    }
}

class Square implements Shape {
    public function area() {
        return "Square ka Area: " . (4 * 4) . "\n";
    }
}

// Ek function jo kisi bhi Shape ko accept karega
function printArea(Shape $shape) {
    echo $shape->area();
}

printArea(new Circle());
printArea(new Square());
echo "Ek hi function ne alag alag forms liye (Polymorphism).\n\n";


// ==========================================
// 4. ABSTRACTION (Complexity Chupana)
// ==========================================
echo "--- 4. ABSTRACTION ---\n";

// Abstract class: Iska direct object nahi banta
abstract class PaymentGateway {
    // Abstract method: Sirf declare kiya, body nahi di
    abstract public function processPayment($amount);

    // Normal method
    public function logTransaction() {
        echo "Transaction Logged in Database.\n";
    }
}

// Child class jo abstract method ko complete karti hai
class StripePayment extends PaymentGateway {
    public function processPayment($amount) {
        echo "Processing $amount via Stripe API...\n";
        $this->logTransaction();
    }
}

$payment = new StripePayment();
$payment->processPayment(1500);
// $gateway = new PaymentGateway(); // ❌ ERROR: Abstract class ka object nahi ban sakta.
echo "User ko sirf 'Pay' ka button dikhta hai, andar ka complex code chupa hua hai (Abstraction).\n\n";

echo "========== END OF PRACTICE ==========\n";