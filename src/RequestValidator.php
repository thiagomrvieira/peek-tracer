<?php

namespace ThiagoVieira\PeekTracer;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class RequestValidator
{
    /**
     * Determine if the request should be traced.
     */
    public function shouldTrace(Request $request): bool
    {
        return PeekTracerConfig::isEnabled() &&
               $this->isValidEnvironment() &&
               $request->acceptsHtml() &&
               !$request->ajax();
    }

    /**
     * Check if current environment is valid for tracing.
     */
    protected function isValidEnvironment(): bool
    {
        $environments = PeekTracerConfig::getAllowedEnvironments();

        return in_array(App::environment(), $environments);
    }
}