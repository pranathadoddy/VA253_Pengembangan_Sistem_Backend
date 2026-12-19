<?php

    echo "String dengan tanda kutip ganda:";
    var_dump("Hello, \n World!");

    echo "String dengan tanda kutip tunggal:";
    var_dump('Hello, \n World!');

    echo " petik ganda dengan slash:";
    echo "Hello, \"World!\"";

    echo "\n";

    echo "\n";

    echo "\n";

    //Heredocs
    echo<<<EOF
Hello, "World!"
Test!
EOF;