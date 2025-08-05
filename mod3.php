<?php
function modThree($input) {
    // Initialize the state, we start at state S0
    $state = 'S0';

    // Define the transition rules based on current state and input digit
    $transitions = [
        'S0' => ['0' => 'S0', '1' => 'S1'],
        'S1' => ['0' => 'S2', '1' => 'S0'],
        'S2' => ['0' => 'S1', '1' => 'S2'],
    ];

    $inputs = str_split($input);

    // Process each character in the input string
    foreach ($inputs as $bit) {
        // Transition to the next state based on the current state and input
        $state = $transitions[$state][$bit];
    }

    // Final state determines the result
    switch ($state) {
        case 'S0':
            return 0;
        case 'S1':
            return 1;
        case 'S2':
            return 2;
        default:
            throw new Exception("Invalid state reached");
    }
}

// Example run
echo modThree("1101") . "\n"; // Output: 1 (13 % 3 = 1)
echo modThree("1110") . "\n"; // Output: 2 (14 % 3 = 2)
echo modThree("1111") . "\n"; // Output: 0 (15 % 3 = 0)



// Test cases
assert(modThree("0001") === 1); // 1 % 3 = 1
assert(modThree("0010") === 2); // 2 % 3 = 2
assert(modThree("0011") === 0); // 3 % 3 = 0
assert(modThree("1101") === 1);
assert(modThree("1110") === 2);
assert(modThree("1111") === 0);
assert(modThree("0") === 0); // 0 % 3 = 0
assert(modThree("1") === 1); // 1 % 3 = 1
assert(modThree("100") === 1); // 4 % 3 = 1
assert(modThree("00000100") === 1); // 4 % 3 = 1
assert(modThree("11111") === 1); // 31 % 4 = 1
assert(modThree("100000") === 2); // 32 % 3 = 2
assert(modThree("100001") === 0); // 33 % 3 = 0

echo "All tests passed.\n";
?>
