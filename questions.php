<?php
$questions = [
    // ==============================
    // BASICS & INTRODUCTION (1-10)
    // ==============================
    [
        "id" => 1,
        "category" => "Basics",
        "question" => "Who developed the C programming language?",
        "options" => ["James Gosling", "Dennis Ritchie", "Bjarne Stroustrup", "Guido van Rossum"],
        "answer" => 1,
        "explanation" => "Dennis Ritchie developed the C programming language at Bell Labs in 1972."
    ],
    [
        "id" => 2,
        "category" => "Basics",
        "question" => "Which of the following is the correct extension of C program files?",
        "options" => [".cpp", ".c", ".java", ".py"],
        "answer" => 1,
        "explanation" => "C source files use the .c extension."
    ],
    [
        "id" => 3,
        "category" => "Basics",
        "question" => "What is the correct syntax to print 'Hello, World!' in C?",
        "options" => [
            "echo('Hello, World!');",
            "System.out.println('Hello, World!');",
            "printf(\"Hello, World!\");",
            "print(\"Hello, World!\");"
        ],
        "answer" => 2,
        "explanation" => "In C, printf() from stdio.h is used to print output to the console."
    ],
    [
        "id" => 4,
        "category" => "Basics",
        "question" => "Which header file is required for printf() and scanf()?",
        "options" => ["<stdlib.h>", "<math.h>", "<stdio.h>", "<string.h>"],
        "answer" => 2,
        "explanation" => "<stdio.h> (Standard Input/Output) provides printf() and scanf() functions."
    ],
    [
        "id" => 5,
        "category" => "Basics",
        "question" => "Every C program must have which function?",
        "options" => ["start()", "begin()", "main()", "run()"],
        "answer" => 2,
        "explanation" => "Every C program must have a main() function which is the entry point of the program."
    ],
    [
        "id" => 6,
        "category" => "Basics",
        "question" => "Which symbol is used to end a statement in C?",
        "options" => [".", ":", "semicolon (;)", "comma (,)"],
        "answer" => 2,
        "explanation" => "In C, every statement must end with a semicolon (;)."
    ],
    [
        "id" => 7,
        "category" => "Basics",
        "question" => "C is a ________ level programming language.",
        "options" => ["Very High", "High", "Middle", "Low"],
        "answer" => 2,
        "explanation" => "C is considered a middle-level language as it combines features of both high-level and low-level languages."
    ],
    [
        "id" => 8,
        "category" => "Basics",
        "question" => "What does IDE stand for in programming?",
        "options" => ["Integrated Development Environment", "Internal Data Extension", "Internet Development Engine", "Integrated Design Editor"],
        "answer" => 0,
        "explanation" => "IDE stands for Integrated Development Environment, which is a software suite for development."
    ],
    [
        "id" => 9,
        "category" => "Basics",
        "question" => "Which of the following is NOT a valid C comment?",
        "options" => ["/* comment */", "// comment", "<!-- comment -->", "Both /* */ and //"],
        "answer" => 2,
        "explanation" => "<!-- --> is an HTML comment syntax. C uses // for single-line and /* */ for multi-line comments."
    ],
    [
        "id" => 10,
        "category" => "Basics",
        "question" => "What is the return type of the main() function in C?",
        "options" => ["void", "int", "char", "float"],
        "answer" => 1,
        "explanation" => "The standard return type of main() is int. It returns 0 for successful execution."
    ],

    // ==============================
    // DATA TYPES & VARIABLES (11-22)
    // ==============================
    [
        "id" => 11,
        "category" => "Data Types",
        "question" => "What is the size of an 'int' data type in a 32-bit system?",
        "options" => ["2 bytes", "4 bytes", "8 bytes", "1 byte"],
        "answer" => 1,
        "explanation" => "In a 32-bit system, an int is typically 4 bytes (32 bits)."
    ],
    [
        "id" => 12,
        "category" => "Data Types",
        "question" => "Which data type is used to store a single character in C?",
        "options" => ["string", "char", "character", "str"],
        "answer" => 1,
        "explanation" => "The char data type is used to store a single character in C."
    ],
    [
        "id" => 13,
        "category" => "Data Types",
        "question" => "What is the format specifier for float in printf()?",
        "options" => ["%d", "%c", "%s", "%f"],
        "answer" => 3,
        "explanation" => "%f is the format specifier for float in printf() and scanf()."
    ],
    [
        "id" => 14,
        "category" => "Data Types",
        "question" => "What is the size of a 'double' data type?",
        "options" => ["4 bytes", "6 bytes", "8 bytes", "16 bytes"],
        "answer" => 2,
        "explanation" => "A double data type is 8 bytes (64 bits) in size."
    ],
    [
        "id" => 15,
        "category" => "Data Types",
        "question" => "Which of these is NOT a basic data type in C?",
        "options" => ["int", "float", "string", "char"],
        "answer" => 2,
        "explanation" => "string is not a basic data type in C. C uses character arrays for strings."
    ],
    [
        "id" => 16,
        "category" => "Data Types",
        "question" => "What does the 'unsigned' keyword do to an integer variable?",
        "options" => [
            "Makes it negative only",
            "Removes negative values, effectively doubling positive range",
            "Makes it a floating point",
            "Changes byte size"
        ],
        "answer" => 1,
        "explanation" => "unsigned int removes negative values, allowing it to store only non-negative numbers, which doubles the positive range."
    ],
    [
        "id" => 17,
        "category" => "Data Types",
        "question" => "What is the format specifier for double in printf()?",
        "options" => ["%f", "%lf", "%d", "%g"],
        "answer" => 1,
        "explanation" => "%lf is the format specifier for double in scanf(). In printf(), %f also works for double."
    ],
    [
        "id" => 18,
        "category" => "Data Types",
        "question" => "What is the range of a signed char?",
        "options" => ["0 to 255", "-128 to 127", "-256 to 255", "0 to 127"],
        "answer" => 1,
        "explanation" => "A signed char ranges from -128 to 127 (8 bits, with one bit for sign)."
    ],
    [
        "id" => 19,
        "category" => "Data Types",
        "question" => "Which keyword is used to declare a constant variable in C?",
        "options" => ["constant", "const", "final", "immutable"],
        "answer" => 1,
        "explanation" => "The const keyword is used to declare constants in C."
    ],
    [
        "id" => 20,
        "category" => "Data Types",
        "question" => "What will sizeof(int) return on most 32-bit systems?",
        "options" => ["2", "4", "8", "1"],
        "answer" => 1,
        "explanation" => "sizeof(int) returns 4 on most 32-bit systems as int occupies 4 bytes."
    ],
    [
        "id" => 21,
        "category" => "Data Types",
        "question" => "How many bytes does a 'long long int' occupy?",
        "options" => ["4 bytes", "6 bytes", "8 bytes", "16 bytes"],
        "answer" => 2,
        "explanation" => "A long long int occupies 8 bytes (64 bits)."
    ],
    [
        "id" => 22,
        "category" => "Data Types",
        "question" => "What is the format specifier for a character in C?",
        "options" => ["%s", "%c", "%char", "%ch"],
        "answer" => 1,
        "explanation" => "%c is the format specifier for a single character in C."
    ],

    // ==============================
    // OPERATORS (23-33)
    // ==============================
    [
        "id" => 23,
        "category" => "Operators",
        "question" => "What does the modulo operator (%) return?",
        "options" => ["Quotient", "Remainder", "Product", "Power"],
        "answer" => 1,
        "explanation" => "The modulo operator (%) returns the remainder after division."
    ],
    [
        "id" => 24,
        "category" => "Operators",
        "question" => "What is the result of 5 / 2 in C (integer division)?",
        "options" => ["2.5", "2", "3", "0"],
        "answer" => 1,
        "explanation" => "Integer division in C truncates the decimal part. 5/2 = 2 (not 2.5)."
    ],
    [
        "id" => 25,
        "category" => "Operators",
        "question" => "Which operator is used to compare two values for equality?",
        "options" => ["=", "==", "!=", "==="],
        "answer" => 1,
        "explanation" => "== is the equality comparison operator. = is the assignment operator."
    ],
    [
        "id" => 26,
        "category" => "Operators",
        "question" => "What does the ++ operator do?",
        "options" => ["Decrements by 1", "Increments by 2", "Increments by 1", "Multiplies by 2"],
        "answer" => 2,
        "explanation" => "The ++ (increment) operator increases a variable's value by 1."
    ],
    [
        "id" => 27,
        "category" => "Operators",
        "question" => "What is the value of 10 % 3?",
        "options" => ["3", "1", "0", "33"],
        "answer" => 1,
        "explanation" => "10 % 3 = 1. (10 = 3*3 + 1, so the remainder is 1)"
    ],
    [
        "id" => 28,
        "category" => "Operators",
        "question" => "Which is the bitwise AND operator in C?",
        "options" => ["&&", "&", "AND", "|"],
        "answer" => 1,
        "explanation" => "& is the bitwise AND operator. && is the logical AND operator."
    ],
    [
        "id" => 29,
        "category" => "Operators",
        "question" => "What does the conditional (ternary) operator ?: do?",
        "options" => [
            "Performs bitwise operation",
            "Evaluates a condition and returns one of two values",
            "Compares three values",
            "Loops three times"
        ],
        "answer" => 1,
        "explanation" => "The ternary operator (condition ? value_if_true : value_if_false) is a shorthand for if-else."
    ],
    [
        "id" => 30,
        "category" => "Operators",
        "question" => "What is the result of (int) 3.9 in C?",
        "options" => ["4", "3", "3.9", "0"],
        "answer" => 1,
        "explanation" => "Casting 3.9 to int truncates the decimal, resulting in 3."
    ],
    [
        "id" => 31,
        "category" => "Operators",
        "question" => "What does >> operator do in C?",
        "options" => ["Right bitwise shift", "Left bitwise shift", "Greater than comparison", "Stream output"],
        "answer" => 0,
        "explanation" => ">> is the right bitwise shift operator. It shifts bits to the right."
    ],
    [
        "id" => 32,
        "category" => "Operators",
        "question" => "What is operator precedence?",
        "options" => [
            "The order in which operators run loops",
            "The order in which operators are evaluated in an expression",
            "The number of operands an operator takes",
            "The speed of operator execution"
        ],
        "answer" => 1,
        "explanation" => "Operator precedence determines the order in which operators are evaluated in an expression."
    ],
    [
        "id" => 33,
        "category" => "Operators",
        "question" => "What is the logical NOT operator in C?",
        "options" => ["~", "NOT", "!", "^"],
        "answer" => 2,
        "explanation" => "! is the logical NOT operator. ~ is the bitwise NOT operator."
    ],

    // ==============================
    // CONTROL FLOW (34-45)
    // ==============================
    [
        "id" => 34,
        "category" => "Control Flow",
        "question" => "Which statement is used to exit a loop prematurely?",
        "options" => ["exit", "stop", "break", "return"],
        "answer" => 2,
        "explanation" => "The break statement exits the nearest enclosing loop or switch statement."
    ],
    [
        "id" => 35,
        "category" => "Control Flow",
        "question" => "What does the 'continue' statement do in a loop?",
        "options" => [
            "Terminates the loop",
            "Skips the current iteration and moves to the next",
            "Pauses the loop",
            "Restarts the loop from beginning"
        ],
        "answer" => 1,
        "explanation" => "continue skips the rest of the current iteration and jumps to the next iteration of the loop."
    ],
    [
        "id" => 36,
        "category" => "Control Flow",
        "question" => "How many times will this loop execute: for(i=0; i<5; i++)?",
        "options" => ["4", "5", "6", "Infinite"],
        "answer" => 1,
        "explanation" => "The loop runs when i=0,1,2,3,4 — a total of 5 times."
    ],
    [
        "id" => 37,
        "category" => "Control Flow",
        "question" => "Which loop guarantees at least one execution?",
        "options" => ["for loop", "while loop", "do-while loop", "foreach loop"],
        "answer" => 2,
        "explanation" => "do-while loop checks the condition after execution, so the body always executes at least once."
    ],
    [
        "id" => 38,
        "category" => "Control Flow",
        "question" => "What keyword is used in a switch statement to handle the default case?",
        "options" => ["else", "otherwise", "default", "other"],
        "answer" => 2,
        "explanation" => "The default keyword in a switch statement handles cases that don't match any case label."
    ],
    [
        "id" => 39,
        "category" => "Control Flow",
        "question" => "What is an infinite loop?",
        "options" => [
            "A loop that runs exactly 1000 times",
            "A loop that never terminates",
            "A loop inside another loop",
            "A loop with no body"
        ],
        "answer" => 1,
        "explanation" => "An infinite loop is one that continues indefinitely because the termination condition is never met."
    ],
    [
        "id" => 40,
        "category" => "Control Flow",
        "question" => "What is the correct syntax for a while loop?",
        "options" => [
            "while(condition) { ... }",
            "while { condition } { ... }",
            "loop(condition) { ... }",
            "do { ... } while;"
        ],
        "answer" => 0,
        "explanation" => "The correct while loop syntax is: while(condition) { body; }"
    ],
    [
        "id" => 41,
        "category" => "Control Flow",
        "question" => "In a switch statement, what happens if there is no 'break' after a case?",
        "options" => [
            "Compiler error",
            "Program crashes",
            "Execution falls through to the next case",
            "Switch exits automatically"
        ],
        "answer" => 2,
        "explanation" => "Without break, execution falls through to subsequent cases until a break or end of switch is reached."
    ],
    [
        "id" => 42,
        "category" => "Control Flow",
        "question" => "What is a nested loop?",
        "options" => [
            "A loop inside a function",
            "A loop inside another loop",
            "A loop with multiple conditions",
            "A recursive loop"
        ],
        "answer" => 1,
        "explanation" => "A nested loop is a loop that exists inside the body of another loop."
    ],
    [
        "id" => 43,
        "category" => "Control Flow",
        "question" => "Which of the following is a valid for loop?",
        "options" => [
            "for(;;)",
            "for(i=0)",
            "for i in range(10)",
            "for(int i)"
        ],
        "answer" => 0,
        "explanation" => "for(;;) is a valid infinite for loop in C with all three parts omitted."
    ],
    [
        "id" => 44,
        "category" => "Control Flow",
        "question" => "What does goto statement do?",
        "options" => [
            "Ends the program",
            "Transfers control to a labeled statement",
            "Goes back to main()",
            "Calls a function"
        ],
        "answer" => 1,
        "explanation" => "goto transfers program control unconditionally to a labeled statement in the same function."
    ],
    [
        "id" => 45,
        "category" => "Control Flow",
        "question" => "What is the output of: if(0) printf(\"Yes\"); else printf(\"No\");",
        "options" => ["Yes", "No", "Error", "Nothing"],
        "answer" => 1,
        "explanation" => "0 is treated as false in C, so the else branch executes, printing 'No'."
    ],

    // ==============================
    // FUNCTIONS (46-57)
    // ==============================
    [
        "id" => 46,
        "category" => "Functions",
        "question" => "What is a function prototype in C?",
        "options" => [
            "The full definition of a function",
            "A declaration that tells the compiler the function's name, return type, and parameters",
            "The first call to a function",
            "A type of function pointer"
        ],
        "answer" => 1,
        "explanation" => "A function prototype declares the function's return type, name, and parameter types before its definition."
    ],
    [
        "id" => 47,
        "category" => "Functions",
        "question" => "What does 'void' as a return type mean?",
        "options" => [
            "Returns 0",
            "Returns NULL",
            "Function returns nothing",
            "Returns any type"
        ],
        "answer" => 2,
        "explanation" => "void means the function does not return any value."
    ],
    [
        "id" => 48,
        "category" => "Functions",
        "question" => "What is recursion in C?",
        "options" => [
            "A function calling another function",
            "A loop inside a function",
            "A function calling itself",
            "Multiple functions with the same name"
        ],
        "answer" => 2,
        "explanation" => "Recursion occurs when a function calls itself directly or indirectly."
    ],
    [
        "id" => 49,
        "category" => "Functions",
        "question" => "What is the difference between call by value and call by reference?",
        "options" => [
            "No difference",
            "Call by value copies the argument; call by reference passes the address",
            "Call by reference copies; call by value passes address",
            "Only call by value exists in C"
        ],
        "answer" => 1,
        "explanation" => "Call by value passes a copy of the variable. Call by reference passes the memory address."
    ],
    [
        "id" => 50,
        "category" => "Functions",
        "question" => "What is a library function in C?",
        "options" => [
            "A function you write yourself",
            "A pre-defined function available in C standard library",
            "A function in the main file",
            "A function that manages memory"
        ],
        "answer" => 1,
        "explanation" => "Library functions like printf(), scanf(), sqrt() are pre-defined in C's standard library."
    ],
    [
        "id" => 51,
        "category" => "Functions",
        "question" => "What is the scope of a local variable?",
        "options" => [
            "Entire program",
            "All files in the project",
            "Only within the function/block where it is declared",
            "Only in the main function"
        ],
        "answer" => 2,
        "explanation" => "Local variables are accessible only within the function or block in which they are declared."
    ],
    [
        "id" => 52,
        "category" => "Functions",
        "question" => "What keyword makes a variable retain its value between function calls?",
        "options" => ["global", "retain", "static", "persistent"],
        "answer" => 2,
        "explanation" => "The static keyword makes a local variable retain its value across multiple function calls."
    ],
    [
        "id" => 53,
        "category" => "Functions",
        "question" => "What is a global variable?",
        "options" => [
            "A variable declared inside main()",
            "A variable declared outside all functions",
            "A variable with the global keyword",
            "A static variable"
        ],
        "answer" => 1,
        "explanation" => "Global variables are declared outside all functions and are accessible from anywhere in the program."
    ],
    [
        "id" => 54,
        "category" => "Functions",
        "question" => "Which function is used to get the absolute value of an integer?",
        "options" => ["absolute()", "abs()", "fabs()", "mod()"],
        "answer" => 1,
        "explanation" => "abs() from <stdlib.h> returns the absolute value of an integer. fabs() is for doubles."
    ],
    [
        "id" => 55,
        "category" => "Functions",
        "question" => "What is the maximum number of parameters a C function can have?",
        "options" => ["10", "100", "255", "No fixed limit"],
        "answer" => 3,
        "explanation" => "C standard doesn't specify a maximum limit on the number of function parameters."
    ],
    [
        "id" => 56,
        "category" => "Functions",
        "question" => "What does the 'extern' keyword do with a variable?",
        "options" => [
            "Makes it external to the CPU",
            "Declares a variable defined in another file",
            "Creates a new scope",
            "Makes it constant"
        ],
        "answer" => 1,
        "explanation" => "extern declares that a variable is defined in another file, enabling cross-file access."
    ],
    [
        "id" => 57,
        "category" => "Functions",
        "question" => "What is the base case in recursion?",
        "options" => [
            "The first call to the function",
            "The condition that stops recursive calls",
            "The last parameter",
            "The return type"
        ],
        "answer" => 1,
        "explanation" => "The base case is a condition that stops the recursive calls, preventing infinite recursion."
    ],

    // ==============================
    // ARRAYS & STRINGS (58-68)
    // ==============================
    [
        "id" => 58,
        "category" => "Arrays & Strings",
        "question" => "How do you declare an array of 5 integers in C?",
        "options" => ["int arr[5];", "array int[5];", "int arr(5);", "arr int[5];"],
        "answer" => 0,
        "explanation" => "The correct syntax for declaring an array is: data_type array_name[size];"
    ],
    [
        "id" => 59,
        "category" => "Arrays & Strings",
        "question" => "What is the index of the first element of an array in C?",
        "options" => ["1", "0", "-1", "Depends on declaration"],
        "answer" => 1,
        "explanation" => "Arrays in C are zero-indexed. The first element is at index 0."
    ],
    [
        "id" => 60,
        "category" => "Arrays & Strings",
        "question" => "What character terminates a string in C?",
        "options" => ["'\\n'", "'.'", "'\\0' (null character)", "' ' (space)"],
        "answer" => 2,
        "explanation" => "Strings in C are null-terminated; they end with the null character '\\0'."
    ],
    [
        "id" => 61,
        "category" => "Arrays & Strings",
        "question" => "Which function is used to find the length of a string?",
        "options" => ["length()", "strlen()", "size()", "strsize()"],
        "answer" => 1,
        "explanation" => "strlen() from <string.h> returns the number of characters in a string (excluding null terminator)."
    ],
    [
        "id" => 62,
        "category" => "Arrays & Strings",
        "question" => "What does strcpy() do?",
        "options" => ["Compares two strings", "Copies one string to another", "Concatenates strings", "Searches for a character"],
        "answer" => 1,
        "explanation" => "strcpy(destination, source) copies the source string into the destination string."
    ],
    [
        "id" => 63,
        "category" => "Arrays & Strings",
        "question" => "What is a multi-dimensional array?",
        "options" => [
            "An array with large elements",
            "An array of arrays",
            "An array with mixed data types",
            "A dynamic array"
        ],
        "answer" => 1,
        "explanation" => "A multi-dimensional array is essentially an array of arrays (e.g., 2D array is an array of 1D arrays)."
    ],
    [
        "id" => 64,
        "category" => "Arrays & Strings",
        "question" => "What does strcat() do?",
        "options" => [
            "Counts characters",
            "Copies a string",
            "Concatenates two strings",
            "Compares two strings"
        ],
        "answer" => 2,
        "explanation" => "strcat(str1, str2) appends (concatenates) str2 at the end of str1."
    ],
    [
        "id" => 65,
        "category" => "Arrays & Strings",
        "question" => "What is the output of: int a[3] = {1, 2, 3}; printf(\"%d\", a[1]);?",
        "options" => ["1", "2", "3", "Error"],
        "answer" => 1,
        "explanation" => "a[1] accesses the second element (index 1), which is 2."
    ],
    [
        "id" => 66,
        "category" => "Arrays & Strings",
        "question" => "Which function compares two strings in C?",
        "options" => ["strcmp()", "strcomp()", "compare()", "strequal()"],
        "answer" => 0,
        "explanation" => "strcmp(str1, str2) compares two strings lexicographically, returning 0 if they are equal."
    ],
    [
        "id" => 67,
        "category" => "Arrays & Strings",
        "question" => "What happens when you access an array out of bounds in C?",
        "options" => [
            "Compiler error",
            "Returns 0 automatically",
            "Undefined behavior",
            "Returns -1"
        ],
        "answer" => 2,
        "explanation" => "Accessing an array out of bounds results in undefined behavior — the program may crash or produce incorrect results."
    ],
    [
        "id" => 68,
        "category" => "Arrays & Strings",
        "question" => "How is a string stored in C?",
        "options" => [
            "As an integer",
            "As a character array ending with '\\0'",
            "As a linked list",
            "As a special string object"
        ],
        "answer" => 1,
        "explanation" => "Strings in C are stored as arrays of characters terminated by a null character '\\0'."
    ],

    // ==============================
    // POINTERS (69-80)
    // ==============================
    [
        "id" => 69,
        "category" => "Pointers",
        "question" => "What is a pointer in C?",
        "options" => [
            "A variable that stores a function name",
            "A variable that stores the memory address of another variable",
            "A variable that points to a file",
            "An index of an array"
        ],
        "answer" => 1,
        "explanation" => "A pointer is a variable that stores the memory address of another variable."
    ],
    [
        "id" => 70,
        "category" => "Pointers",
        "question" => "Which operator is used to get the address of a variable?",
        "options" => ["*", "&", "->", "%"],
        "answer" => 1,
        "explanation" => "The & (address-of) operator returns the memory address of a variable."
    ],
    [
        "id" => 71,
        "category" => "Pointers",
        "question" => "Which operator dereferences a pointer?",
        "options" => ["&", "->", "*", "#"],
        "answer" => 2,
        "explanation" => "The * (dereference) operator accesses the value stored at the memory address held by a pointer."
    ],
    [
        "id" => 72,
        "category" => "Pointers",
        "question" => "What is a NULL pointer?",
        "options" => [
            "A pointer pointing to zero value",
            "A pointer pointing to address 0 or no memory location",
            "An uninitialized pointer",
            "A pointer to an integer 0"
        ],
        "answer" => 1,
        "explanation" => "A NULL pointer is a pointer that points to no valid memory location (typically address 0)."
    ],
    [
        "id" => 73,
        "category" => "Pointers",
        "question" => "What is a dangling pointer?",
        "options" => [
            "A pointer that hasn't been initialized",
            "A pointer that points to freed/deallocated memory",
            "A pointer to a function",
            "A pointer to NULL"
        ],
        "answer" => 1,
        "explanation" => "A dangling pointer points to memory that has been freed/deallocated, which can cause undefined behavior."
    ],
    [
        "id" => 74,
        "category" => "Pointers",
        "question" => "What is pointer arithmetic?",
        "options" => [
            "Multiplying two pointers",
            "Performing arithmetic operations on pointer addresses",
            "Converting pointer to integer",
            "Adding two memory addresses"
        ],
        "answer" => 1,
        "explanation" => "Pointer arithmetic involves incrementing/decrementing pointers to navigate through memory (especially useful with arrays)."
    ],
    [
        "id" => 75,
        "category" => "Pointers",
        "question" => "What is a void pointer?",
        "options" => [
            "A pointer with no address",
            "A pointer that can point to any data type",
            "A pointer to a void function",
            "A NULL pointer"
        ],
        "answer" => 1,
        "explanation" => "A void pointer (void*) is a generic pointer that can point to any data type."
    ],
    [
        "id" => 76,
        "category" => "Pointers",
        "question" => "What does *ptr++ do?",
        "options" => [
            "Increments the value at ptr",
            "Increments the pointer address first",
            "Accesses value at ptr then increments the pointer",
            "Decrements the pointer"
        ],
        "answer" => 2,
        "explanation" => "Due to operator precedence, *ptr++ first dereferences ptr (gets the value), then increments the pointer."
    ],
    [
        "id" => 77,
        "category" => "Pointers",
        "question" => "Which function allocates memory dynamically?",
        "options" => ["new()", "alloc()", "malloc()", "create()"],
        "answer" => 2,
        "explanation" => "malloc() (memory allocation) from <stdlib.h> dynamically allocates memory at runtime."
    ],
    [
        "id" => 78,
        "category" => "Pointers",
        "question" => "What does free() do?",
        "options" => [
            "Frees up CPU",
            "Releases dynamically allocated memory back to the system",
            "Clears a variable",
            "Terminates the program"
        ],
        "answer" => 1,
        "explanation" => "free() releases previously allocated memory back to the operating system to prevent memory leaks."
    ],
    [
        "id" => 79,
        "category" => "Pointers",
        "question" => "What is a function pointer?",
        "options" => [
            "A pointer returned by a function",
            "A pointer that stores the address of a function",
            "A function that returns a pointer",
            "A pointer inside a function"
        ],
        "answer" => 1,
        "explanation" => "A function pointer stores the address of a function, allowing functions to be called indirectly."
    ],
    [
        "id" => 80,
        "category" => "Pointers",
        "question" => "What is the difference between malloc() and calloc()?",
        "options" => [
            "malloc allocates and initializes to zero; calloc doesn't initialize",
            "calloc allocates and initializes to zero; malloc doesn't initialize",
            "No difference",
            "calloc allocates strings; malloc allocates integers"
        ],
        "answer" => 1,
        "explanation" => "calloc() allocates memory and initializes all bytes to zero. malloc() allocates memory but doesn't initialize it."
    ],

    // ==============================
    // STRUCTURES & UNIONS (81-90)
    // ==============================
    [
        "id" => 81,
        "category" => "Structures",
        "question" => "What is a structure in C?",
        "options" => [
            "A built-in data type",
            "A user-defined data type that groups related variables of different types",
            "A type of array",
            "A function that groups operations"
        ],
        "answer" => 1,
        "explanation" => "A structure (struct) is a user-defined data type that groups related variables of different types under one name."
    ],
    [
        "id" => 82,
        "category" => "Structures",
        "question" => "How do you access a member of a structure using a pointer?",
        "options" => ["struct.member", "struct::member", "ptr->member", "ptr.member"],
        "answer" => 2,
        "explanation" => "The arrow operator (->) is used to access structure members through a pointer."
    ],
    [
        "id" => 83,
        "category" => "Structures",
        "question" => "What keyword is used to define a structure?",
        "options" => ["class", "record", "struct", "type"],
        "answer" => 2,
        "explanation" => "The struct keyword is used to define a structure in C."
    ],
    [
        "id" => 84,
        "category" => "Structures",
        "question" => "What is the difference between a structure and a union?",
        "options" => [
            "No difference",
            "Structure members share memory; union members have separate memory",
            "Union members share memory; structure members have separate memory",
            "Unions can only store integers"
        ],
        "answer" => 2,
        "explanation" => "In a union, all members share the same memory location. In a structure, each member has its own memory."
    ],
    [
        "id" => 85,
        "category" => "Structures",
        "question" => "What is typedef used for?",
        "options" => [
            "Defining new variables",
            "Creating an alias for a data type",
            "Typecast a variable",
            "Defining constants"
        ],
        "answer" => 1,
        "explanation" => "typedef creates an alias (alternative name) for an existing data type, improving code readability."
    ],
    [
        "id" => 86,
        "category" => "Structures",
        "question" => "What is the size of a union with int (4 bytes) and char (1 byte)?",
        "options" => ["5 bytes", "4 bytes", "1 byte", "8 bytes"],
        "answer" => 1,
        "explanation" => "A union's size equals the size of its largest member. The int (4 bytes) is largest, so union size is 4 bytes."
    ],
    [
        "id" => 87,
        "category" => "Structures",
        "question" => "Can a structure contain a pointer to itself?",
        "options" => ["No, it's impossible", "Yes, this is used in linked lists", "Only if using typedef", "Only for void pointers"],
        "answer" => 1,
        "explanation" => "A structure can contain a pointer to its own type, which is the basis for linked lists and trees."
    ],
    [
        "id" => 88,
        "category" => "Structures",
        "question" => "What is a bit field in a structure?",
        "options" => [
            "A field storing bits",
            "A structure member that specifies how many bits it should occupy",
            "A bit-manipulation function",
            "A Boolean field"
        ],
        "answer" => 1,
        "explanation" => "Bit fields allow structure members to occupy a specified number of bits, saving memory."
    ],
    [
        "id" => 89,
        "category" => "Structures",
        "question" => "What is an enum in C?",
        "options" => [
            "A type of array",
            "A user-defined type consisting of named integer constants",
            "A function type",
            "A type of pointer"
        ],
        "answer" => 1,
        "explanation" => "An enum (enumeration) is a user-defined type that consists of named integer constants."
    ],
    [
        "id" => 90,
        "category" => "Structures",
        "question" => "What is the default starting value of an enum constant?",
        "options" => ["-1", "0", "1", "Undefined"],
        "answer" => 1,
        "explanation" => "By default, the first enum constant starts at 0 and subsequent ones increment by 1."
    ],

    // ==============================
    // FILE I/O & PREPROCESSOR (91-105)
    // ==============================
    [
        "id" => 91,
        "category" => "File I/O",
        "question" => "Which function is used to open a file in C?",
        "options" => ["open()", "fopen()", "fileopen()", "openfile()"],
        "answer" => 1,
        "explanation" => "fopen() opens a file and returns a FILE pointer. NULL is returned if the file cannot be opened."
    ],
    [
        "id" => 92,
        "category" => "File I/O",
        "question" => "What mode opens a file for writing (creating new or overwriting)?",
        "options" => ["\"r\"", "\"w\"", "\"a\"", "\"rw\""],
        "answer" => 1,
        "explanation" => "\"w\" mode opens a file for writing. It creates the file if it doesn't exist and truncates it if it does."
    ],
    [
        "id" => 93,
        "category" => "File I/O",
        "question" => "Which function closes a file in C?",
        "options" => ["close()", "fileclose()", "fclose()", "end()"],
        "answer" => 2,
        "explanation" => "fclose() closes a file that was opened with fopen() and flushes any buffered data."
    ],
    [
        "id" => 94,
        "category" => "File I/O",
        "question" => "What does EOF stand for in C?",
        "options" => ["End of Function", "End of File", "Error of Format", "End of Flow"],
        "answer" => 1,
        "explanation" => "EOF stands for End of File, typically defined as -1 in stdio.h."
    ],
    [
        "id" => 95,
        "category" => "File I/O",
        "question" => "Which function writes a string to a file?",
        "options" => ["fprintf()", "fputs()", "fwrite()", "All of the above"],
        "answer" => 3,
        "explanation" => "All three — fprintf(), fputs(), and fwrite() — can be used to write strings to a file."
    ],
    [
        "id" => 96,
        "category" => "Preprocessor",
        "question" => "What does the #define directive do?",
        "options" => [
            "Defines a variable",
            "Defines a macro or symbolic constant",
            "Defines a function",
            "Declares a header file"
        ],
        "answer" => 1,
        "explanation" => "#define creates a preprocessor macro. It replaces the identifier with its value before compilation."
    ],
    [
        "id" => 97,
        "category" => "Preprocessor",
        "question" => "What is the purpose of #include?",
        "options" => [
            "Includes a library at runtime",
            "Inserts the contents of a header file into the source code before compilation",
            "Creates a link to a file",
            "Includes a variable from another file"
        ],
        "answer" => 1,
        "explanation" => "#include tells the preprocessor to insert the contents of the specified header file into the source."
    ],
    [
        "id" => 98,
        "category" => "Preprocessor",
        "question" => "What is the difference between #include <file> and #include \"file\"?",
        "options" => [
            "No difference",
            "<file> searches system directories; \"file\" searches current directory first",
            "\"file\" searches system directories; <file> searches current directory",
            "<file> is for C++; \"file\" is for C"
        ],
        "answer" => 1,
        "explanation" => "<file> searches standard include paths. \"file\" first searches the current directory, then standard paths."
    ],
    [
        "id" => 99,
        "category" => "Preprocessor",
        "question" => "What does #ifdef check?",
        "options" => [
            "If a variable is defined",
            "If a macro has been defined with #define",
            "If a file exists",
            "If a function is defined"
        ],
        "answer" => 1,
        "explanation" => "#ifdef checks if a macro has been previously defined with #define, for conditional compilation."
    ],
    [
        "id" => 100,
        "category" => "Preprocessor",
        "question" => "Which preprocessor directive is used to end a conditional block?",
        "options" => ["#end", "#endif", "#close", "#enddef"],
        "answer" => 1,
        "explanation" => "#endif ends a conditional compilation block started by #if, #ifdef, or #ifndef."
    ],
    [
        "id" => 101,
        "category" => "Memory",
        "question" => "What is a memory leak?",
        "options" => [
            "RAM hardware failure",
            "Dynamically allocated memory that is never freed",
            "Stack overflow",
            "Accessing freed memory"
        ],
        "answer" => 1,
        "explanation" => "A memory leak occurs when dynamically allocated memory is never freed, causing the program to consume more and more memory."
    ],
    [
        "id" => 102,
        "category" => "Memory",
        "question" => "What is the stack in C memory?",
        "options" => [
            "A data structure for sorting",
            "A memory region for dynamically allocated memory",
            "A region of memory used for local variables and function calls",
            "The operating system memory"
        ],
        "answer" => 2,
        "explanation" => "The stack is a memory region that stores local variables and manages function call frames (LIFO structure)."
    ],
    [
        "id" => 103,
        "category" => "Memory",
        "question" => "What is the heap in C memory?",
        "options" => [
            "Memory for global variables",
            "Memory for code/instructions",
            "A region used for dynamic memory allocation via malloc/calloc",
            "The CPU cache"
        ],
        "answer" => 2,
        "explanation" => "The heap is the region of memory used for dynamic memory allocation (malloc, calloc, realloc, free)."
    ],
    [
        "id" => 104,
        "category" => "Memory",
        "question" => "What does realloc() do?",
        "options" => [
            "Re-initializes memory to zero",
            "Reallocates previously allocated memory to a new size",
            "Reads from allocated memory",
            "Releases allocated memory"
        ],
        "answer" => 1,
        "explanation" => "realloc() changes the size of a previously allocated memory block. It may move the block to a new location."
    ],
    [
        "id" => 105,
        "category" => "Memory",
        "question" => "What is a stack overflow?",
        "options" => [
            "Too much data stored in an array",
            "When the stack memory is exhausted, often caused by infinite recursion",
            "An error in the heap",
            "When malloc() fails"
        ],
        "answer" => 1,
        "explanation" => "Stack overflow occurs when the call stack exceeds its limit, commonly caused by infinite or deep recursion."
    ],
    [
        "id" => 106,
        "category" => "Advanced",
        "question" => "What is a macro with arguments called?",
        "options" => ["Function macro", "Parameterized macro", "Object-like macro", "Inline macro"],
        "answer" => 1,
        "explanation" => "A macro that takes arguments is called a parameterized (or function-like) macro, e.g., #define SQUARE(x) ((x)*(x))."
    ],
    [
        "id" => 107,
        "category" => "Advanced",
        "question" => "What does the volatile keyword tell the compiler?",
        "options" => [
            "The variable may change unexpectedly and should not be cached/optimized",
            "The variable is very fast",
            "The variable is in volatile memory",
            "The variable will never change"
        ],
        "answer" => 0,
        "explanation" => "volatile tells the compiler not to optimize accesses to the variable, as it may change outside the program's control."
    ],
    [
        "id" => 108,
        "category" => "Advanced",
        "question" => "What is type casting in C?",
        "options" => [
            "Changing a variable's name",
            "Converting a variable from one data type to another",
            "Casting a memory address",
            "Creating a type alias"
        ],
        "answer" => 1,
        "explanation" => "Type casting converts a variable from one data type to another, either implicitly or explicitly."
    ],
    [
        "id" => 109,
        "category" => "Advanced",
        "question" => "What is the difference between ++i and i++?",
        "options" => [
            "No difference",
            "++i is post-increment; i++ is pre-increment",
            "++i is pre-increment (value used after increment); i++ is post-increment (value used before increment)",
            "++i increments by 2; i++ increments by 1"
        ],
        "answer" => 2,
        "explanation" => "++i pre-increments (value used is already incremented). i++ post-increments (value used before increment)."
    ],
    [
        "id" => 110,
        "category" => "Advanced",
        "question" => "What is the purpose of the register keyword?",
        "options" => [
            "Registers the variable with the OS",
            "Suggests storing the variable in a CPU register for faster access",
            "Declares a global variable",
            "Makes a variable read-only"
        ],
        "answer" => 1,
        "explanation" => "register suggests the compiler store the variable in a CPU register for faster access (modern compilers mostly ignore it)."
    ],
];

shuffle($questions);
return $questions;
?>
