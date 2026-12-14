<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { Globe } from '@lucide/vue';
import { dashboard, login } from '@/routes';
/* @chisel-registration */
import { register } from '@/routes';
/* @end-chisel-registration */

const page = usePage();
</script>

<template>
    <header class="border-b border-border/70 bg-background/90 backdrop-blur">
        <nav
            class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4 lg:px-8"
            aria-label="Main navigation"
        >
            <a href="#" class="flex items-center gap-3">
                <span
                    class="flex size-10 items-center justify-center rounded-xl bg-primary text-primary-foreground"
                    aria-hidden="true"
                >
                    <Globe class="size-5" :stroke-width="1.8" />
                </span>
                <span class="text-lg font-semibold tracking-tight">
                    Language Center
                </span>
            </a>

            <div class="hidden items-center gap-8 text-sm md:flex">
                <a
                    href="#programs"
                    class="text-muted-foreground transition hover:text-foreground"
                >
                    Programs
                </a>
                <a
                    href="#about"
                    class="text-muted-foreground transition hover:text-foreground"
                >
                    About us
                </a>
            </div>

            <div class="flex items-center gap-3">
                <template v-if="page.props.auth.user">
                    <Link
                        :href="dashboard()"
                        class="rounded-lg bg-primary px-4 py-2 text-sm font-medium text-primary-foreground transition hover:opacity-90"
                    >
                        Dashboard
                    </Link>
                </template>
                <template v-else>
                    <Link
                        :href="login()"
                        class="rounded-lg px-3 py-2 text-sm font-medium text-muted-foreground transition hover:text-foreground"
                    >
                        Log in
                    </Link>
                    <!-- @chisel-registration -->
                    <Link
                        :href="register()"
                        class="rounded-lg bg-primary px-4 py-2 text-sm font-medium text-primary-foreground transition hover:opacity-90"
                    >
                        Create account
                    </Link>
                    <!-- @end-chisel-registration -->
                </template>
            </div>
        </nav>
    </header>
</template>
