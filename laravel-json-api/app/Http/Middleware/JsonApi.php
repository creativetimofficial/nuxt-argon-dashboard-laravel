<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class JsonApi
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        $jsonData = $request->json()->all();
        
        if (isset($jsonData['data']) && isset($jsonData['data']['attributes'])) {
            $input = $jsonData['data']['attributes'];
            $request->merge($input);
        } elseif ($request->has('data')) {
            $input = $request->data['attributes'];
            $request->replace($input);
        }

        return $next($request);
    }
}
