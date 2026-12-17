<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PublicPortalController extends Controller
{
    /**
     * Central authenticated dashboard dispatcher (Controller-based so route:cache works in production).
     */
    public function dashboardRedirect(): RedirectResponse
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        if ($user->isCoordinator()) {
            return redirect()->route('coordinator.dashboard');
        }

        return redirect()->route('member.dashboard');
    }

    /**
     * Display the public landing page with integrated authentication modal.
     */
    public function index(): View
    {
        $departments = Department::where('is_active', true)->orderBy('name')->get();
        $siteSettings = [
            'name' => SiteSetting::get('site_name', 'NEXORA'),
            'tagline' => SiteSetting::get('site_tagline', 'Manage Tasks. Achieve More.'),
            'description' => SiteSetting::get('site_description', 'Task & Workflow Management Platform'),
            'credit' => SiteSetting::get('creator_credit', 'Designed & Developed by Aditya Saputra'),
            'version' => SiteSetting::get('system_version', 'v1.0.0 Enterprise'),
        ];

        return view('public.landing', compact('departments', 'siteSettings'));
    }

    /**
     * Check status of registration by NIP or email (excludes admin accounts & masks PII).
     */
    public function checkStatus(Request $request): View
    {
        $identifier = trim((string) $request->input('identifier', $request->query('identifier', '')));
        $searchedUser = null;
        $maskedEmail = null;
        $maskedNip = null;
        $searched = false;

        if ($identifier !== '') {
            $searched = true;
            $searchedUser = User::with('department')
                ->where('role', '!=', 'admin')
                ->where(function ($q) use ($identifier) {
                    $q->where('nip', $identifier)
                        ->orWhere('email', strtolower($identifier));
                })
                ->first();

            if ($searchedUser) {
                $maskedEmail = $this->maskEmail((string) $searchedUser->email);
                $maskedNip = $searchedUser->nip ? $this->maskNip((string) $searchedUser->nip) : '-';
            }
        }

        return view('public.registration-status', compact('identifier', 'searchedUser', 'maskedEmail', 'maskedNip', 'searched'));
    }

    /**
     * Display "Tentang NEXORA" page.
     */
    public function about(): View
    {
        return view('public.about');
    }

    /**
     * Display "Solusi" page.
     */
    public function solutions(): View
    {
        return view('public.solutions');
    }

    /**
     * Display "Fitur" page.
     */
    public function features(): View
    {
        return view('public.features');
    }

    /**
     * Display "Panduan" page.
     */
    public function guide(): View
    {
        return view('public.guide');
    }

    private function maskEmail(string $email): string
    {
        if (! str_contains($email, '@')) {
            return '***';
        }

        [$local, $domain] = explode('@', $email, 2);
        $visible = mb_substr($local, 0, min(2, mb_strlen($local)));

        return $visible.'***@'.$domain;
    }

    private function maskNip(string $nip): string
    {
        $len = mb_strlen($nip);
        if ($len <= 6) {
            return str_repeat('*', $len);
        }

        return mb_substr($nip, 0, 4).str_repeat('*', max(3, $len - 7)).mb_substr($nip, -3);
    }
}
