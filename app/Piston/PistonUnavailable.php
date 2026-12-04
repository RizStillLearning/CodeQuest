<?php

namespace App\Piston;

use RuntimeException;

/**
 * The Piston server couldn't run the code: it's down, too slow, or refused the request.
 * Nothing about the learner's code is known, so nothing should be graded.
 */
class PistonUnavailable extends RuntimeException {}
