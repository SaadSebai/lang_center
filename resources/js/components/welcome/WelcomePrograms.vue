<script setup lang="ts">
import type { Subject } from '@/types/welcome';

defineProps<{
    subjects: Subject[];
}>();
</script>

<template>
    <section id="programs" class="scroll-mt-20 py-20 sm:py-24">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
            <div
                class="flex flex-col justify-between gap-5 sm:flex-row sm:items-end"
            >
                <div class="max-w-2xl">
                    <p
                        class="text-sm font-semibold tracking-wide text-primary uppercase"
                    >
                        Find your path
                    </p>
                    <h2
                        class="mt-3 text-3xl font-semibold tracking-tight sm:text-4xl"
                    >
                        Explore our programs
                    </h2>
                    <p class="mt-4 text-muted-foreground">
                        Find a subject that sparks your curiosity and start
                        learning with a teacher who has your goals in mind.
                    </p>
                </div>
                <p class="text-sm text-muted-foreground">
                    {{ subjects.length }} available
                    {{ subjects.length === 1 ? 'subject' : 'subjects' }}
                </p>
            </div>

            <div
                v-if="subjects.length"
                class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-3"
            >
                <article
                    v-for="(subject, index) in subjects"
                    :key="subject.id"
                    class="group flex flex-col rounded-2xl border border-border bg-card p-6 transition duration-200 hover:-translate-y-1 hover:shadow-lg hover:shadow-black/5"
                >
                    <div
                        class="flex size-11 items-center justify-center rounded-xl text-lg font-semibold"
                        :class="
                            index % 3 === 0
                                ? 'bg-primary/10 text-primary'
                                : index % 3 === 1
                                  ? 'bg-amber-500/10 text-amber-700 dark:text-amber-300'
                                  : 'bg-emerald-500/10 text-emerald-700 dark:text-emerald-300'
                        "
                        aria-hidden="true"
                    >
                        {{ subject.name.slice(0, 1).toUpperCase() }}
                    </div>
                    <h3 class="mt-5 text-xl font-semibold">
                        {{ subject.name }}
                    </h3>
                    <p
                        class="mt-2 min-h-12 text-sm leading-6 text-muted-foreground"
                    >
                        {{
                            subject.description ||
                            `Build your ${subject.name} skills with a course designed around real conversations.`
                        }}
                    </p>
                    <div
                        class="mt-5 flex items-center justify-between border-t border-border pt-4 text-sm"
                    >
                        <span class="text-muted-foreground">
                            {{ subject.courses_count }}
                            {{
                                subject.courses_count === 1
                                    ? 'course'
                                    : 'courses'
                            }}
                        </span>
                        <span v-if="subject.courses[0]" class="font-medium">
                            From
                            {{
                                Number(
                                    subject.courses[0].monthly_price,
                                ).toLocaleString()
                            }}/mo
                        </span>
                    </div>
                </article>
            </div>
            <div
                v-else
                class="mt-10 rounded-2xl border border-dashed border-border bg-card px-6 py-12 text-center"
            >
                <h3 class="text-lg font-semibold">Programs are on their way</h3>
                <p class="mt-2 text-sm text-muted-foreground">
                    Check back soon to explore our available courses.
                </p>
            </div>
        </div>
    </section>
</template>
