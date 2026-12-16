<?php

echo "partial output";
if ($nested) {
    ob_start();
    echo "nested output";
}
throw $failure;
