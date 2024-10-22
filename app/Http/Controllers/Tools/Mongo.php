<?php

namespace App\Http\Controllers\Tools;

use MongoDB\BSON\ObjectId;

class Mongo
{
    public static function objectId($id)
    {
        return new ObjectId($id);
    }
}
