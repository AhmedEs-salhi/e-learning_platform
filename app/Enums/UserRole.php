<?php

namespace App\Enums;

enum UserRole : String
{
    case admin = 'Admin';
    case instructor = 'Instructor';
    case student = 'Student';

}
