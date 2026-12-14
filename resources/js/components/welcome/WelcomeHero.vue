<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { ArrowDownToLine } from '@lucide/vue';
import { dashboard, login } from '@/routes';
/* @chisel-registration */
import { register } from '@/routes';
/* @end-chisel-registration */

const page = usePage();
</script>

<template>
    <section class="relative isolate overflow-hidden border-b border-border/60">
        <div
            class="absolute -top-32 right-0 -z-10 size-[30rem] rounded-full bg-primary/10 blur-3xl"
            aria-hidden="true"
        />
        <div
            class="mx-auto grid max-w-7xl items-center gap-14 px-6 py-20 md:py-28 lg:grid-cols-[1.05fr_0.95fr] lg:px-8"
        >
            <div class="max-w-2xl">
                <p
                    class="mb-6 inline-flex items-center gap-2 rounded-full border border-border bg-card px-3 py-1.5 text-sm text-muted-foreground"
                >
                    <span
                        class="size-2 rounded-full bg-primary"
                        aria-hidden="true"
                    />
                    Learn at your pace. Speak with confidence.
                </p>
                <h1
                    class="text-4xl leading-tight font-semibold tracking-tight sm:text-5xl lg:text-6xl"
                >
                    A new language
                    <span class="text-primary">opens a new world.</span>
                </h1>
                <p
                    class="mt-6 max-w-xl text-lg leading-8 text-muted-foreground"
                >
                    Build real-world skills with supportive teachers, practical
                    courses, and a community that helps you keep moving forward.
                </p>
                <div class="mt-9 flex flex-wrap items-center gap-4">
                    <Link
                        v-if="page.props.auth.user"
                        :href="dashboard()"
                        class="inline-flex items-center gap-2 rounded-lg bg-primary px-5 py-3 text-sm font-semibold text-primary-foreground shadow-sm transition hover:opacity-90"
                    >
                        Go to your dashboard
                        <span aria-hidden="true">&rarr;</span>
                    </Link>
                    <template v-else>
                        <!-- @chisel-registration -->
                        <Link
                            :href="register()"
                            class="inline-flex items-center gap-2 rounded-lg bg-primary px-5 py-3 text-sm font-semibold text-primary-foreground shadow-sm transition hover:opacity-90"
                        >
                            Start learning
                            <span aria-hidden="true">&rarr;</span>
                        </Link>
                        <!-- @end-chisel-registration -->
                        <Link
                            :href="login()"
                            class="rounded-lg border border-border bg-background px-5 py-3 text-sm font-semibold transition hover:bg-muted"
                        >
                            I already have an account
                        </Link>
                    </template>
                </div>
                <div
                    class="mt-10 flex items-center gap-3 text-sm text-muted-foreground"
                >
                    <div class="flex -space-x-2" aria-hidden="true">
                        <span
                            class="flex size-8 items-center justify-center rounded-full border-2 border-background bg-primary/20 text-xs font-semibold text-primary"
                        >
                            A
                        </span>
                        <span
                            class="flex size-8 items-center justify-center rounded-full border-2 border-background bg-amber-500/20 text-xs font-semibold text-amber-700 dark:text-amber-300"
                        >
                            M
                        </span>
                        <span
                            class="flex size-8 items-center justify-center rounded-full border-2 border-background bg-emerald-500/20 text-xs font-semibold text-emerald-700 dark:text-emerald-300"
                        >
                            S
                        </span>
                    </div>
                    <span>A welcoming place to start your next chapter</span>
                </div>
            </div>

            <div class="relative mx-auto w-full max-w-xl">
                <div
                    class="absolute -inset-4 -z-10 rounded-[2rem] bg-primary/10 blur-2xl"
                    aria-hidden="true"
                />
                <div
                    class="overflow-hidden rounded-3xl border border-border bg-card p-6 shadow-xl shadow-black/5 sm:p-8"
                >
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p
                                class="text-sm font-medium text-muted-foreground"
                            >
                                YOUR NEXT CHAPTER
                            </p>
                            <h2
                                class="mt-2 text-2xl font-semibold tracking-tight"
                            >
                                Start with a hello.
                            </h2>
                        </div>
                        <span
                            class="rounded-full bg-primary/10 px-3 py-1 text-xs font-medium text-primary"
                        >
                            Learn by doing
                        </span>
                    </div>

                    <div class="my-8 rounded-2xl bg-muted/60 p-5 sm:p-6">
                        <div class="mb-5 flex items-center justify-between">
                            <span
                                class="text-sm font-medium text-muted-foreground"
                            >
                                Choose your first phrase
                            </span>
                            <span class="text-xs text-muted-foreground">
                                01 / 03
                            </span>
                        </div>
                        <div
                            class="rounded-xl border border-border bg-background p-5"
                        >
                            <p class="text-sm text-muted-foreground">French</p>
                            <p class="mt-2 text-2xl font-medium tracking-tight">
                                Bonjour !
                            </p>
                            <p class="mt-1 text-sm text-muted-foreground">
                                Hello!
                            </p>
                        </div>
                        <div class="mt-5 flex gap-2">
                            <span
                                class="h-1.5 flex-1 rounded-full bg-primary"
                            />
                            <span class="h-1.5 flex-1 rounded-full bg-border" />
                            <span class="h-1.5 flex-1 rounded-full bg-border" />
                        </div>
                    </div>

                    <div class="flex items-center gap-4">
                        <span
                            class="flex size-11 shrink-0 items-center justify-center rounded-full bg-primary/10 text-primary"
                            aria-hidden="true"
                        >
                            <ArrowDownToLine
                                class="size-5"
                                :stroke-width="1.8"
                            />
                        </span>
                        <div>
                            <p class="font-medium">
                                Small steps, lasting progress
                            </p>
                            <p class="mt-1 text-sm text-muted-foreground">
                                Learn useful skills for everyday life.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>
