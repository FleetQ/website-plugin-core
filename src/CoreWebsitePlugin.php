<?php

namespace FleetQ\WebsitePluginCore;

use FleetQ\PluginSdk\Contracts\FleetPlugin;
use FleetQ\PluginSdk\Contracts\WebsiteBlockProvider;

class CoreWebsitePlugin implements FleetPlugin, WebsiteBlockProvider
{
    public function getId(): string
    {
        return 'website-core';
    }

    public function getName(): string
    {
        return 'Website Builder Core';
    }

    public function getVersion(): string
    {
        return '1.0.0';
    }

    public function register(): void {}

    public function boot(): void {}

    public function getBlocks(): array
    {
        return [
            'fleetq-navbar' => [
                'label' => 'Navbar',
                'category' => 'Layout',
                'media' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="3" width="20" height="4" rx="1"/></svg>',
                'content' => '<nav class="flex items-center justify-between px-6 py-4 bg-white shadow-sm"><div class="font-bold text-xl text-gray-900">Your Brand</div><div class="flex gap-6"><a href="#" class="text-gray-600 hover:text-gray-900">Home</a><a href="#" class="text-gray-600 hover:text-gray-900">About</a><a href="#" class="text-gray-600 hover:text-gray-900">Contact</a></div><a href="#" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Get Started</a></nav>',
            ],
            'fleetq-hero' => [
                'label' => 'Hero Section',
                'category' => 'Sections',
                'media' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="2" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/></svg>',
                'content' => '<section class="py-20 px-6 bg-gradient-to-br from-blue-600 to-purple-700 text-white text-center"><h1 class="text-5xl font-bold mb-6">Your Amazing Headline</h1><p class="text-xl mb-8 opacity-90 max-w-2xl mx-auto">Describe your value proposition in one compelling sentence that makes visitors want to learn more.</p><div class="flex gap-4 justify-center"><a href="#" class="px-8 py-3 bg-white text-blue-600 font-semibold rounded-lg hover:bg-gray-100">Get Started</a><a href="#" class="px-8 py-3 border-2 border-white text-white font-semibold rounded-lg hover:bg-white/10">Learn More</a></div></section>',
            ],
            'fleetq-features' => [
                'label' => 'Features Grid',
                'category' => 'Sections',
                'media' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="2" width="9" height="9" rx="1"/><rect x="13" y="2" width="9" height="9" rx="1"/><rect x="2" y="13" width="9" height="9" rx="1"/><rect x="13" y="13" width="9" height="9" rx="1"/></svg>',
                'content' => '<section class="py-16 px-6 bg-white"><div class="max-w-6xl mx-auto"><h2 class="text-3xl font-bold text-center text-gray-900 mb-12">Why Choose Us</h2><div class="grid grid-cols-1 md:grid-cols-3 gap-8"><div class="text-center p-6"><div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center mx-auto mb-4"><svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg></div><h3 class="text-xl font-semibold mb-2">Fast & Reliable</h3><p class="text-gray-600">Lightning-fast performance you can count on.</p></div><div class="text-center p-6"><div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center mx-auto mb-4"><svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div><h3 class="text-xl font-semibold mb-2">Easy to Use</h3><p class="text-gray-600">Intuitive interface designed for everyone.</p></div><div class="text-center p-6"><div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center mx-auto mb-4"><svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/></svg></div><h3 class="text-xl font-semibold mb-2">24/7 Support</h3><p class="text-gray-600">Our team is always here to help you succeed.</p></div></div></div></section>',
            ],
            'fleetq-pricing' => [
                'label' => 'Pricing Table',
                'category' => 'Sections',
                'media' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>',
                'content' => '<section class="py-16 px-6 bg-gray-50"><div class="max-w-5xl mx-auto"><h2 class="text-3xl font-bold text-center text-gray-900 mb-12">Simple Pricing</h2><div class="grid grid-cols-1 md:grid-cols-3 gap-8"><div class="bg-white rounded-2xl p-8 shadow-sm border border-gray-200"><h3 class="text-lg font-semibold text-gray-900 mb-2">Starter</h3><div class="text-4xl font-bold text-gray-900 mb-6">$9<span class="text-lg font-normal text-gray-500">/mo</span></div><ul class="space-y-3 mb-8 text-gray-600"><li class="flex items-center gap-2"><svg class="w-4 h-4 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>5 projects</li><li class="flex items-center gap-2"><svg class="w-4 h-4 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>Basic support</li></ul><a href="#" class="block w-full py-2 text-center border-2 border-blue-600 text-blue-600 rounded-lg hover:bg-blue-50">Get Started</a></div><div class="bg-blue-600 rounded-2xl p-8 shadow-lg text-white relative"><span class="absolute -top-3 left-1/2 -translate-x-1/2 bg-orange-400 text-white text-xs font-bold px-3 py-1 rounded-full">Popular</span><h3 class="text-lg font-semibold mb-2">Pro</h3><div class="text-4xl font-bold mb-6">$29<span class="text-lg font-normal opacity-75">/mo</span></div><ul class="space-y-3 mb-8 opacity-90"><li class="flex items-center gap-2"><svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>Unlimited projects</li><li class="flex items-center gap-2"><svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>Priority support</li></ul><a href="#" class="block w-full py-2 text-center bg-white text-blue-600 font-semibold rounded-lg hover:bg-gray-100">Get Started</a></div><div class="bg-white rounded-2xl p-8 shadow-sm border border-gray-200"><h3 class="text-lg font-semibold text-gray-900 mb-2">Enterprise</h3><div class="text-4xl font-bold text-gray-900 mb-6">Custom</div><ul class="space-y-3 mb-8 text-gray-600"><li class="flex items-center gap-2"><svg class="w-4 h-4 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>Everything in Pro</li><li class="flex items-center gap-2"><svg class="w-4 h-4 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>Dedicated support</li></ul><a href="#" class="block w-full py-2 text-center border-2 border-gray-300 text-gray-600 rounded-lg hover:bg-gray-50">Contact Us</a></div></div></div></section>',
            ],
            'fleetq-cta' => [
                'label' => 'Call to Action',
                'category' => 'Sections',
                'media' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 15l6-6m0 0l-6-6m6 6H9a6 6 0 000 12h3"/></svg>',
                'content' => '<section class="py-16 px-6 bg-blue-600 text-white text-center"><h2 class="text-3xl font-bold mb-4">Ready to Get Started?</h2><p class="text-xl opacity-90 mb-8 max-w-xl mx-auto">Join thousands of satisfied customers. No credit card required.</p><a href="#" class="px-8 py-3 bg-white text-blue-600 font-semibold rounded-lg hover:bg-gray-100 text-lg">Start Free Trial</a></section>',
            ],
            'fleetq-footer' => [
                'label' => 'Footer',
                'category' => 'Layout',
                'media' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="17" width="20" height="4" rx="1"/></svg>',
                'content' => '<footer class="bg-gray-900 text-gray-400 py-12 px-6"><div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-4 gap-8"><div><div class="font-bold text-xl text-white mb-4">Your Brand</div><p class="text-sm">Building amazing products for amazing people.</p></div><div><h4 class="font-semibold text-white mb-4">Product</h4><ul class="space-y-2 text-sm"><li><a href="#" class="hover:text-white">Features</a></li><li><a href="#" class="hover:text-white">Pricing</a></li><li><a href="#" class="hover:text-white">Changelog</a></li></ul></div><div><h4 class="font-semibold text-white mb-4">Company</h4><ul class="space-y-2 text-sm"><li><a href="#" class="hover:text-white">About</a></li><li><a href="#" class="hover:text-white">Blog</a></li><li><a href="#" class="hover:text-white">Careers</a></li></ul></div><div><h4 class="font-semibold text-white mb-4">Legal</h4><ul class="space-y-2 text-sm"><li><a href="#" class="hover:text-white">Privacy</a></li><li><a href="#" class="hover:text-white">Terms</a></li></ul></div></div><div class="max-w-6xl mx-auto mt-8 pt-8 border-t border-gray-800 text-sm text-center">© 2024 Your Brand. All rights reserved.</div></footer>',
            ],
            'fleetq-text-block' => [
                'label' => 'Text Block',
                'category' => 'Content',
                'content' => '<section class="py-12 px-6 max-w-3xl mx-auto"><h2 class="text-2xl font-bold text-gray-900 mb-4">Section Title</h2><p class="text-gray-600 leading-relaxed">Your content goes here. Edit this text to describe your products, services, or story. Keep it clear and concise.</p></section>',
            ],
            'fleetq-image-text' => [
                'label' => 'Image + Text',
                'category' => 'Content',
                'content' => '<section class="py-12 px-6"><div class="max-w-5xl mx-auto flex flex-col md:flex-row items-center gap-12"><img src="https://placehold.co/500x400" alt="Feature image" class="rounded-xl w-full md:w-1/2 object-cover"/><div class="md:w-1/2"><h2 class="text-3xl font-bold text-gray-900 mb-4">Your Headline Here</h2><p class="text-gray-600 leading-relaxed mb-6">Describe what makes your product or service unique. Focus on the benefits, not just the features.</p><a href="#" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Learn More</a></div></div></section>',
            ],
        ];
    }

    public function getEditorScripts(): array
    {
        return [];
    }

    public function getEditorStyles(): array
    {
        return [];
    }
}
