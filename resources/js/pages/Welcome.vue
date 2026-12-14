<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import WelcomeAbout from '@/components/welcome/WelcomeAbout.vue';
import WelcomeFooter from '@/components/welcome/WelcomeFooter.vue';
import WelcomeHeader from '@/components/welcome/WelcomeHeader.vue';
import WelcomeHero from '@/components/welcome/WelcomeHero.vue';
import WelcomePrograms from '@/components/welcome/WelcomePrograms.vue';
import type { Subject } from '@/types/welcome';

defineProps<{
    subjects: Subject[];
}>();
</script>

<template>
    <Head title="Welcome">
        <meta
            name="description"
            content="Discover language courses and build confidence for your next conversation."
        />
    </Head>

    <div
        class="min-h-screen bg-background text-foreground transition-colors duration-300"
    >
        <WelcomeHeader />

        <main>
            <WelcomeHero />
            <WelcomePrograms :subjects="subjects" />
            <WelcomeAbout />
        </main>

        <WelcomeFooter />
    </div>
</template>
