<template>
    <section
        id="faq"
        class="scroll-mt-24 bg-white py-20 sm:scroll-mt-28 sm:py-28"
    >
        <div class="mx-auto w-full max-w-3xl px-5 sm:px-8">
            <h2
                class="text-[2.15rem] font-bold leading-[1.12] tracking-tight text-surface-950 sm:text-[3.15rem]"
            >
                Straight answers.
            </h2>
            <span
                class="mt-3 block h-0.5 w-10 rounded-full bg-brand-600"
                aria-hidden="true"
            ></span>
            <p
                class="mt-4 max-w-md text-[15px] leading-relaxed text-surface-500 sm:text-base"
            >
                We’ve collected the questions we hear most.
                <br />
                Clear answers so you can start with confidence.
            </p>

            <ul class="mt-8 space-y-2.5 sm:mt-10">
                <li
                    v-for="(item, index) in items"
                    :key="item.question"
                    class="overflow-hidden rounded-2xl transition-[background-color,box-shadow] duration-[350ms] ease-[cubic-bezier(0.22,1,0.36,1)] motion-reduce:transition-none"
                    :class="
                        openIndex === index
                            ? 'bg-[#eef6f2] shadow-sm shadow-brand-900/5'
                            : 'bg-[#f6f9f8]'
                    "
                >
                    <button
                        type="button"
                        class="flex w-full items-center gap-4 px-4 py-4 text-left outline-none transition-colors focus-visible:ring-2 focus-visible:ring-brand-600/30 focus-visible:ring-offset-2 sm:px-5 sm:py-5"
                        :aria-expanded="openIndex === index"
                        :aria-controls="`faq-panel-${index}`"
                        :id="`faq-trigger-${index}`"
                        @click="toggle(index)"
                    >
                        <span
                            class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-brand-50 text-brand-700"
                        >
                            <FaqIcon :name="item.icon" />
                        </span>
                        <span
                            class="min-w-0 flex-1 text-[15px] font-semibold leading-snug text-surface-950 sm:text-base"
                        >
                            {{ item.question }}
                        </span>
                        <span
                            class="flex h-8 w-8 shrink-0 items-center justify-center text-surface-400"
                            aria-hidden="true"
                        >
                            <span
                                class="inline-flex h-5 w-5 origin-center transform-gpu transition-transform duration-[400ms] ease-[cubic-bezier(0.22,1,0.36,1)] will-change-transform [backface-visibility:hidden] motion-reduce:transition-none motion-reduce:will-change-auto"
                                :class="
                                    openIndex === index
                                        ? 'rotate-180'
                                        : 'rotate-0'
                                "
                            >
                                <svg
                                    viewBox="0 0 256 256"
                                    fill="currentColor"
                                    class="h-5 w-5"
                                >
                                    <path
                                        d="M212.24,100.24l-80,80a6,6,0,0,1-8.48,0l-80-80a6,6,0,0,1,8.48-8.48L128,167.51l75.76-75.75a6,6,0,0,1,8.48,8.48Z"
                                    />
                                </svg>
                            </span>
                        </span>
                    </button>
                    <div
                        :id="`faq-panel-${index}`"
                        role="region"
                        :aria-labelledby="`faq-trigger-${index}`"
                        class="grid transition-[grid-template-rows] duration-[350ms] ease-[cubic-bezier(0.22,1,0.36,1)] motion-reduce:transition-none"
                        :class="
                            openIndex === index
                                ? 'grid-rows-[1fr]'
                                : 'grid-rows-[0fr]'
                        "
                    >
                        <div class="min-h-0 overflow-hidden">
                            <p
                                class="px-4 pb-5 pl-[5.25rem] text-sm leading-relaxed text-surface-600 transition-opacity duration-[350ms] ease-[cubic-bezier(0.22,1,0.36,1)] motion-reduce:transition-none sm:px-5 sm:pl-[5.5rem] sm:text-[15px]"
                                :class="
                                    openIndex === index
                                        ? 'opacity-100'
                                        : 'opacity-0'
                                "
                            >
                                {{ item.answer }}
                            </p>
                        </div>
                    </div>
                </li>
            </ul>
        </div>
    </section>
</template>

<script setup lang="ts">
import FaqIcon, {
    type FaqIconName,
} from '@/Components/domain/landing/FaqIcon.vue';
import { ref } from 'vue';

const openIndex = ref(-1);

const items: {
    question: string;
    answer: string;
    icon: FaqIconName;
}[] = [
    {
        question: 'Are the reviews actually verified?',
        answer: 'Yes. A review request is tied to that specific job. The customer gets a link after the work. You cannot edit or delete what they write — which is why it is worth trusting.',
        icon: 'shield-check',
    },
    {
        question: 'Do my jobs stay private?',
        answer: 'You choose what to share. Site addresses stay off the public profile. Only the photos and reviews you publish appear on your page.',
        icon: 'lock',
    },
    {
        question: 'How do customers pay me?',
        answer: 'You invoice in-app and send it on WhatsApp. Customers pay you the way they already do. KraftBunk does not take a cut of the job.',
        icon: 'invoice',
    },
    {
        question: 'Is this tax software?',
        answer: 'No. KraftBunk keeps a running estimate of what to set aside from your jobs. That is an estimate, not tax, legal or accounting advice, and it does not submit to HMRC.',
        icon: 'wallet',
    },
    {
        question: 'What does it cost to start?',
        answer: 'Start free. No card required. Pay when the app earns its keep, and cancel anytime.',
        icon: 'pound',
    },
];

const toggle = (index: number) => {
    openIndex.value = openIndex.value === index ? -1 : index;
};
</script>
