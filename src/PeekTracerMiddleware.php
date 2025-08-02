<?php

namespace ThiagoVieira\PeekTracer;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use ThiagoVieira\PeekTracer\PeekTracerConfig;
use ThiagoVieira\PeekTracer\TemplateTracker;
use ThiagoVieira\PeekTracer\DebugBarInjector;
use ThiagoVieira\PeekTracer\RequestValidator;

class PeekTracerMiddleware
{
    /**
     * Template tracker instance.
     */
    protected TemplateTracker $tracker;

    /**
     * Debug bar injector instance.
     */
    protected DebugBarInjector $injector;

    /**
     * Request validator instance.
     */
    protected RequestValidator $validator;

    /**
     * Create a new middleware instance.
     */
    public function __construct(
        TemplateTracker $tracker,
        DebugBarInjector $injector,
        RequestValidator $validator
    ) {
        $this->tracker = $tracker;
        $this->injector = $injector;
        $this->validator = $validator;
    }

    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!$this->validator->shouldTrace($request)) {
            return $next($request);
        }

        $this->registerViewTracker();

        $response = $next($request);

        return $this->injector->inject($response);
    }

    /**
     * Register the view tracker.
     */
    protected function registerViewTracker(): void
    {
        $this->tracker->register();
    }


}