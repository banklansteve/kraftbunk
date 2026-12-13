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

            <div
                class="mt-8 rounded-[1.75rem] border border-surface-200/80 bg-white p-2.5 shadow-[0_12px_40px_-28px_rgba(15,23,42,0.22)] sm:mt-10 sm:p-3"
            >
                <ul class="space-y-2">
                    <li
                        v-for="(item, index) in items"
                        :key="item.question"
                        class="overflow-hidden rounded-[1.25rem] transition-[background-color,box-shadow] duration-[350ms] ease-[cubic-bezier(0.22,1,0.36,1)] motion-reduce:transition-none"
                        :class="
                            openIndex === index
                                ? 'bg-[#eef6f2] shadow-sm shadow-brand-900/5'
                                : 'bg-[#f7faf9]'
                        "
                    >
                        <button
                            type="button"
                            class="flex w-full items-center gap-3.5 px-4 py-4 text-left outline-none transition-colors focus-visible:ring-2 focus-visible:ring-brand-600/30 focus-visible:ring-offset-2 sm:gap-4 sm:px-5 sm:py-5"
                            :aria-expanded="openIndex === index"
                            :aria-controls="`faq-panel-${index}`"
                            :id="`faq-trigger-${index}`"
                            @click="toggle(index)"
                        >
                            <span
                                class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-brand-50 text-brand-700"
                            >
                                <svg
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.5"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    aria-hidden="true"
                                    class="h-5 w-5"
                                >
                                    <template
                                        v-if="item.icon === 'shield-check'"
                                    >
                                        <path
                                            d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"
                                        />
                                        <path d="m9 12 2 2 4-4" />
                                    </template>
                                    <template v-else-if="item.icon === 'lock'">
                                        <rect
                                            width="18"
                                            height="11"
                                            x="3"
                                            y="11"
                                            rx="2"
                                            ry="2"
                                        />
                                        <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                                    </template>
                                    <template v-else-if="item.icon === 'file'">
                                        <path
                                            d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"
                                        />
                                        <path d="M14 2v4a2 2 0 0 0 2 2h4" />
                                    </template>
                                    <template
                                        v-else-if="item.icon === 'wallet'"
                                    >
                                        <path
                                            d="M19 7V4a1 1 0 0 0-1-1H5a2 2 0 0 0 0 4h15a1 1 0 0 1 1 1v4h-3a2 2 0 0 0 0 4h3a1 1 0 0 0 1-1v-2a1 1 0 0 0-1-1"
                                        />
                                        <path
                                            d="M3 5v14a2 2 0 0 0 2 2h15a1 1 0 0 0 1-1v-4"
                                        />
                                    </template>
                                    <template v-else>
                                        <path d="M18 7c0-5.333-8-5.333-8 0" />
                                        <path d="M10 7v14" />
                                        <path d="M6 21h12" />
                                        <path d="M6 13h10" />
                                    </template>
                                </svg>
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
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="1.75"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        class="h-5 w-5"
                                    >
                                        <path d="m6 9 6 6 6-6" />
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
                                    class="px-4 pb-5 pl-[4.5rem] text-sm leading-relaxed text-surface-600 transition-opacity duration-[350ms] ease-[cubic-bezier(0.22,1,0.36,1)] motion-reduce:transition-none sm:px-5 sm:pl-[4.75rem] sm:text-[15px]"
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
        </div>
    </section>
</template>

<script setup lang="ts">
import { ref } from 'vue';

type FaqIcon = 'shield-check' | 'lock' | 'file' | 'wallet' | 'pound';

const openIndex = ref(0);

const items: {
    question: string;
    answer: string;
    icon: FaqIcon;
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
        icon: 'file',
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
