<h3>
    <?php
    //i. Find maximum number from an array
    $numbers = [10, 45, 2, 89, 32, 55, 88, 95, 45, 89];
    $max = max($numbers);
    echo "(i) Maximum number: " . $max . "<br>";

    //ii. Find 2nd max number from an array 
    $maxnum = array_unique($numbers);
    rsort($maxnum);
    $secondMax = $maxnum[1];
    echo "(ii) 2nd Maximum number: " . $secondMax . "<br>";

    //iii. Sort array from min to max
    $minnum = $numbers;
    sort($minnum);
    echo "(iii) Min to Max: <pre>";
    print_r($minnum);
    echo "</pre>";

    //iv. Calculate average number of an array
    $sum = array_sum($numbers);
    $count = count($numbers);
    $average = $sum / $count;
    echo "(iv) Average: " . $average . "<br>";

    //v. Merging 2 different types of array together
    $names = ["Rahim", "Karim", "Jabed"];
    $merged = array_merge($numbers, $names);
    echo "(v) Merged Array: <pre>";
    print_r($merged);
    echo "</pre>";

    //vi. Search data from an array
    $search = 45;
    if (in_array($search, $numbers)) {
        echo "(vi) Search data: " . $search . " Found" . "<br>";
    } else {
        echo "(vi) Search data: " . $search . " Not Found" . "<br>";
    }

    //vii. Show array data in lowercase and uppercase
    echo "(vii) Uppercase: ";
    foreach ($names as $name) {
        echo strtoupper($name) . " ";
    }
    echo "<br>";
    echo "Lowercase: ";
    foreach ($names as $name) {
        echo strtolower($name) . " ";
    }
    echo "<br>";

    // viii. Get unique values
    $uniqueNumbers = array_unique($numbers);
    echo "(viii) Unique values: <pre>";
    print_r($uniqueNumbers);
    echo "</pre>";

    // ix. Remove duplicate values
    $uniqueNumbers = array_unique($numbers);
    echo "(ix) After removing duplicates: <pre>";
    print_r($uniqueNumbers);
    echo "</pre>";

    // x. Check if email address is unique
    $emails = ["abc@gmail.com", "xyz@yahoo.com", "rahim@gmail.com"];
    $newEmail = "xyz@yahoo.com";

    if (in_array($newEmail, $emails)) {
        echo "(x) Email: " . $newEmail . " is Not Unique." . "<br>";
    } else {
        echo "(x) Email: " . $newEmail . " is Unique." . "<br>";
    }

    // xi. Check unique username
    $usernames = ["rahim", "karim", "jabed"];
    $newUsername = "rahim";

    if (in_array($newUsername, $usernames)) {
        echo "(xi) User name: " . $newUsername . " is Not Unique." . "<br>";
    } else {
        echo "(xi) User name: " . $newUsername . " is Unique." . "<br>";
    }

    // xii. Merge 2 comma separated lists with unique value only
    $list1 = "apple,banana,orange";
    $list2 = "banana,kiwi,apple";
    $array1 = explode(",", $list1);
    $array2 = explode(",", $list2);
    $merged = array_merge($array1, $array2);
    $unique = array_unique($merged);
    $unique = array_values($unique);
    $finalList = implode(",", $unique);
    echo "(xii) Merged unique list: " . $finalList . "<br>";

    // xiii. Difference between 2 multi-dimensional arrays
    $arrayA = [
        ["id" => 1, "name" => "Rahim"],
        ["id" => 2, "name" => "Karim"],
        ["id" => 3, "name" => "Jabed"]
    ];
    $arrayB = [
        ["id" => 2, "name" => "Karim"],
        ["id" => 4, "name" => "Sakib"]
    ];
    $difference = array_udiff($arrayA, $arrayB, function ($a, $b) {
        return $a['id'] <=> $b['id'];
    });
    echo "(xiii) Difference between Array A and Array B: <pre>";
    print_r($difference);
    echo "</pre>";

    // xiv. Check if all values are string or not
    $values = ["apple", "banana", "orange"];
    $allStrings = allValuesAreStrings($values);
    if ($allStrings) {
        echo "(xiv) All values are strings.<br>";
    } else {
        echo "(xiv) Not all values are strings.<br>";
    }

    function allValuesAreStrings($array)
    {
        foreach ($array as $value) {
            if (!is_string($value)) {
                return false;
            }
        }
        return true;
    }

    // xv. Union of 2 arrays
    $array1 = [1, 2, 3, 4];
    $array2 = [3, 4, 5, 6];
    $union = array_unique(array_merge($array1, $array2));
    echo "(xv) Union of Array 1 and Array 2: <pre>";
    print_r($union);
    echo "</pre>";

    // xvi. Filter out array data with some specific keys
    $data = [
        ["id" => 1, "name" => "Rahim", "age" => 25],
        ["id" => 2, "name" => "Karim", "age" => 30],
        ["id" => 3, "name" => "Jabed", "age" => 28]
    ];

    $filtered = array_map(function ($item) {
        return [
            "id" => $item["id"],
            "name" => $item["name"]
        ];
    }, $data);

    echo "(xvi) Filtered data: <pre>";
    print_r($filtered);
    echo "</pre>";

    // xvii. Filter a multi-dimensional array.
    $students = [
        ["id" => 1, "name" => "Rahim", "age" => 20],
        ["id" => 2, "name" => "Karim", "age" => 22],
        ["id" => 3, "name" => "Jabed", "age" => 19],
        ["id" => 4, "name" => "Rahman", "age" => 22],
    ];
    $ageToFilter = 22;
    $filtered = array_filter($students, function ($student) use ($ageToFilter) {
        return $student['age'] == $ageToFilter;
    });
    echo "(xvii) Filtered students by age- $ageToFilter: <pre>";
    print_r($filtered);
    echo "</pre>";

    // xviii. Remove all white spaces from an array
    $values = [" apple ", " banana ", " orange ", "  mango  "];
    $trimmed = array_map('trim', $values);
    echo "(xviii) Array without white spaces: <pre>";
    print_r($trimmed);
    echo "</pre>";

    // xix. Combine 2 array and use one array data as keys and others as values
    $keys = ["name", "age", "city"];
    $values = ["Rahim", 25, "Dhaka"];
    $combined = array_combine($keys, $values);
    echo "(xix) Combined array: <pre>";
    print_r($combined);
    echo "</pre>";

    // xx. Convert string to array
    $string = "apple,banana,orange";
    $array = explode(",", $string);
    echo "(xx) Converted array: <pre>";
    print_r($array);
    echo "</pre>";
    ?>
</h3>
