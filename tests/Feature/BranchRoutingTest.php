<?php

namespace Tests\Feature;

use App\Models\Branch;
use App\Models\Hotel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Verifies the /b/{branch:slug} public routes resolve correctly
 * via ResolveBranch middleware and 404 for unknown branches.
 */
class BranchRoutingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedRoles();
    }

    public function test_unknown_branch_slug_returns_404(): void
    {
        $hotel = Hotel::factory()->create();
        Branch::factory()->for($hotel)->create(['slug' => 'cairo', 'is_active' => true]);

        // Bind tenant if app expects it
        app()->instance('tenant', $hotel);

        $response = $this->get('/b/does-not-exist');
        $response->assertNotFound();
    }

    public function test_inactive_branch_returns_404(): void
    {
        $hotel = Hotel::factory()->create();
        Branch::factory()->for($hotel)->create(['slug' => 'closed', 'is_active' => false]);
        app()->instance('tenant', $hotel);

        $response = $this->get('/b/closed');
        $response->assertNotFound();
    }

    public function test_resolve_branch_middleware_binds_branch_in_container(): void
    {
        $hotel  = Hotel::factory()->create();
        $branch = Branch::factory()->for($hotel)->create(['slug' => 'sharm', 'is_active' => true]);

        $middleware = new \App\Http\Middleware\ResolveBranch();
        $request    = \Illuminate\Http\Request::create('/b/sharm', 'GET');
        $request->setRouteResolver(function () use ($branch) {
            $route = new \Illuminate\Routing\Route(['GET'], '/b/{branch}', []);
            $route->bind(\Illuminate\Http\Request::create('/b/sharm'));
            $route->setParameter('branch', $branch->slug);
            return $route;
        });

        app()->instance('tenant', $hotel);

        $resolved = null;
        $middleware->handle($request, function ($req) use (&$resolved) {
            $resolved = app('branch');
            return response('ok');
        });

        $this->assertNotNull($resolved);
        $this->assertSame($branch->id, $resolved->id);

        app()->forgetInstance('branch');
        app()->forgetInstance('tenant');
    }
}
