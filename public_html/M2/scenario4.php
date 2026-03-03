<?php
// copilot: disable
// @ts-nocheck
require_once "base.php";

$ucid = "amd235"; // <-- set your ucid

// Don't edit the arrays below, they are used to test your code
$array1 = ["hello world!", "php programming", "special@#$%^&characters", "numbers 123 456", "mIxEd CaSe InPut!"];
$array2 = ["hello world", "php programming", "this is a title case test", "capitalize every word", "mixEd CASE input"];
$array3 = ["  hello   world  ", "php    programming  ", "  extra    spaces  between   words   ",
    "      leading and trailing spaces      ", "multiple      spaces"];
$array4 = ["hello world", "php programming", "short", "a", "even"];


function transformText($arr, $arrayNumber) {
    echo "<div class='problem-item'>";
    // Only make edits between the designated "Start" and "End" comments
    printScenario4ArrayInfo($arr, $arrayNumber);
    // This should be solved without Copilot auto-completion, to toggle it, click the Copilot chat bubble at the top of the editor.
    //  Configure inline suggestions to "Disabled Inline Suggestions" (or similar) when writing code for this problem.
   
    // Challenge 1: Remove non-alphanumeric characters except spaces
    // Challenge 2: Convert text to Title Case
    // Challenge 3: Remove leading/trailing spaces and remove duplicate spaces between words
    // Result 1-3: Assign final phrase to `placeholderForModifiedPhrase`
    // Challenge 4 (extra credit): Extract up to middle 3 characters (beginning starts at middle of phrase, exclude the first and last character for shorter phrases, effectively middle index +/- 1)
    // Assign result to 'placeholderForMiddleCharacters'
    // If not enough characters in a word, instead assign "Not enough characters" to `placeholderForMiddleCharacters`

    $placeholderForModifiedPhrase = "";
    $placeholderForMiddleCharacters = "";
    foreach ($arr as $index => $text) {
        // Start Solution Edits
        // Step 1: sketch out plan using comments (include ucid and date)
        // Step 2: Add/commit your outline of comments (required for full credit)
        // Step 3: Add code to solve the problem (add/commit as needed)

        // amd235, 3/1/26 - To remove non-alphanumeric characters, I can use preg_replace() for the array and replace special characters in each array value with an empty string
        $alphanumeric_strings = preg_replace('/[^a-zA-Z0-9\s]/', '', $text);
        // amd235, 3/1/26 - To convert text to Title Case, I can change the strings to lowercase first, then use ucwords() to capitalize the first letter in each word
        $lowercase = strtolower($alphanumeric_strings);
        $title_case = ucwords($lowercase);
        // amd235, 3/1/26 - To remove excess spaces, I can use trim() for the leading/trailing spaces and preg_replace() the duplicate spaces with a singular space
        $trimmed = trim($title_case);
        $no_excess_space = preg_replace('/\s+/', ' ', $trimmed);
        // amd235, 3/1/26 - I can assign the final string to $placeholderForModifiedPhrase after the previous steps
        $placeholderForModifiedPhrase = $no_excess_space;
        // amd235, 3/1/26 - In order to extract the middle 3 characters, I can find the length using strlen() then divide it in half to reach the middle number, then add and subtract the middle number by 1 and create a substring
        // amd235, 3/1/26 - To exclude the first and last characters for shorter phrases, I can say that if the length is less than or equal to five, then make a new substring without the first and last index, then assign the value
        // amd235, 3/1/26 - Check if there are less than 3 characters, then make the value of $placeholderForMiddleCharacters "Not enough characters"
        $length = strlen($placeholderForModifiedPhrase);
        if ($length < 3) {
            $placeholderForMiddleCharacters = "Not enough characters";
        }
        else {
            if ($length <= 5) {
                $short_substr = substr($placeholderForModifiedPhrase, 1, $length-2);
                $length = strlen($short_substr);
            } else {
                $short_substr = $placeholderForModifiedPhrase;
            }
            $middle_index = floor($length / 2);
            if ($length >= 3) {
                $placeholderForMiddleCharacters = substr($short_substr, $middle_index - 1, 3);
            } else {
                $placeholderForMiddleCharacters = $short_substr;
            }
        }
        // End Solution Edits
    
        printScenario4Transformations($index, $placeholderForModifiedPhrase, $placeholderForMiddleCharacters);
        
    }

    echo "</div>";
}

// Run the problem
printHeader($ucid, 4);
echo "<div class='scenario4-grid'>";
transformText($array1, 1);
transformText($array2, 2);
transformText($array3, 3);
transformText($array4, 4);
echo "</div>";
printFooter($ucid, 4);

?>