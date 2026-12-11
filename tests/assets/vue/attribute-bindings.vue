<template>
    <div>
        <span :title="gettext('Bound attribute message')">{{ gettext('Template message') }}</span>
        <button
            class="button"
            v-text="gettext('Directive message')"
        ></button>
    </div>
</template>
