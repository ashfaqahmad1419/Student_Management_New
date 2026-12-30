<?php

echo "========== OOP 4 PILLARS (AC EXAMPLE) ==========\n\n";

// ==========================================
// 1. ENCAPSULATION (Data Hiding)
// ==========================================
echo "--- 1. ENCAPSULATION (AC Ka Andar Ka Gas) ---\n";

class AirConditioner {
    // 🔒 Private: Yeh AC ka Gas hai. Koi bahar se direct gas nikal ya daal nahi sakta.
    private $gasLevel = 100; 
    
    // 🔒 Private: AC ki temperature. Direct change nahi hogi.
    private $temperature = 24; 

    // ✅ Public Method: Remote ka "ON" button. Isse hi gas check hoti hai.
    public function turnOn() {
        if ($this->gasLevel > 0) {
            echo "AC is ON. Cooling started at {$this->temperature}°C.\n";
        } else {
            echo "AC mein gas khatam hai. Service bulayein!\n";
        }
    }

    // ✅ Public Method: Remote ka "+" button. Temperature badhata hai (lekin limit ke andar).
    public function increaseTemp() {
        if ($this->temperature < 30) {
            $this->temperature += 1;
            echo "Temperature increased to {$this->temperature}°C.\n";
        } else {
            echo "Temperature 30°C se zyada nahi ho sakti!\n";
        }
    }

    // ✅ Public Method: Sirf batata hai, change nahi kar sakta.
    public function checkGas() {
        return "Current Gas Level: {$this->gasLevel}%\n";
    }
}

$myAC = new AirConditioner();
$myAC->turnOn();
$myAC->increaseTemp();
echo $myAC->checkGas();
// ❌ $myAC->gasLevel = 0; // Error! Kyunke gas private hai, direct haath nahi laga sakte.
echo "Security: Gas aur Temperature direct change nahi ho sakti (Encapsulation).\n\n";


// ==========================================
// 2. INHERITANCE (Wirasat / Parent-Child)
// ==========================================
echo "--- 2. INHERITANCE (Split AC aur Window AC) ---\n";

// 👨 Parent Class: Aam (General) AC
class GeneralAC {
    // Har AC mein ek motor hoti hai
    public function startMotor() {
        echo "Motor started. Cooling process begins...\n";
    }
}

// 👦 Child Class 1: Split AC (Parent se startMotor le liya)
class SplitAC extends GeneralAC {
    // Split AC ki apni khaas cheez
    public function blowAirFromTop() {
        echo "Air is blowing from the top indoor unit.\n";
    }
}

// 👦 Child Class 2: Window AC (Parent se startMotor le liya)
class WindowAC extends GeneralAC {
    // Window AC ki apni khaas cheez
    public function blowAirFromFront() {
        echo "Air is blowing from the front grill.\n";
    }
}

$split = new SplitAC();
echo "Split AC: ";
$split->startMotor();        // Parent (GeneralAC) se mila
$split->blowAirFromTop();    // Apna khud ka

$window = new WindowAC();
echo "Window AC: ";
$window->startMotor();       // Parent (GeneralAC) se mila
$window->blowAirFromFront(); // Apna khud ka
echo "Dono ACs ne Motor start karne ka code reuse kiya (Inheritance).\n\n";


// ==========================================
// 3. POLYMORPHISM (Many Forms / Ek Button, Kai Kaam)
// ==========================================
echo "--- 3. POLYMORPHISM (Remote ka 'Mode' Button) ---\n";

// 🔌 Interface: Remote ka rule. Jo bhi Mode banega, usko 'act' karna aayega.
interface ACMode {
    public function act();
}

// Mode 1: Cool Mode
class CoolMode implements ACMode {
    public function act() {
        echo "AC is cooling the room rapidly.\n";
    }
}

// Mode 2: Fan Mode
class FanMode implements ACMode {
    public function act() {
        echo "AC is just blowing normal air (No cooling).\n";
    }
}

// 🌟 Ek function jo kisi bhi Mode ko accept karta hai (Polymorphism)
function pressRemoteMode(ACMode $mode) {
    $mode->act(); // Bas 'act' karwaya, farq nahi parta kaunsa mode hai
}

echo "Pressing Cool Mode: ";
pressRemoteMode(new CoolMode());

echo "Pressing Fan Mode: ";
pressRemoteMode(new FanMode());
echo "Ek hi 'act' function ne alag alag forms liye (Polymorphism).\n\n";


// ==========================================
// 4. ABSTRACTION (Complexity Chupana)
// ==========================================
echo "--- 4. ABSTRACTION (AC Ka Compressor) ---\n";

// 🏗️ Abstract Class: Iska direct object nahi ban sakta. 
// Yeh ek blueprint hai. (Jaise aap direct 'Compressor' nahi khareed sakte, company khareedti hai).
abstract class ACCompressor {
    // Abstract Method: Sirf naam diya, code nahi. 
    // Jo bhi compressor banega, usko ye kaam LAZMI karna hoga.
    abstract public function pumpGas();

    // Normal Method: Logging (Jo sab mein common hai)
    public function checkPressure() {
        echo "Checking gas pressure... Safe!\n";
    }
}

// 🏭 Actual Compressor (Jo andar chupta hai, user ko nahi dikhta)
class InverterCompressor extends ACCompressor {
    // Abstract method ko complete kiya
    public function pumpGas() {
        echo "Pumping gas smoothly using Inverter Technology.\n";
        $this->checkPressure();
    }
}

$compressor = new InverterCompressor();
// User ko sirf AC ON karne se farq parta hai, usko compressor ka pata nahi hota
echo "AC ON kar rahe hain: \n";
$compressor->pumpGas(); 

// ❌ $direct = new ACCompressor(); // Error: Abstract class ka object nahi ban sakta.
echo "User ko sirf thandi hawa mehsoos hoti hai, andar ka complex compressor chupa hua hai (Abstraction).\n\n";

echo "========== END OF AC OOP PRACTICE ==========\n";