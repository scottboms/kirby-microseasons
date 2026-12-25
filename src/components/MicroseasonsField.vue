<template>
  <k-field
    class="k-microseasons"
    :help="help"
    :input="false"
    :label="label"
    :name="name"
    :type="type"
  >
    <k-box v-if="microSeason" :theme="theme" :icon="icon">
      <div class="k-microseasons-content" :data-layout="layout">
        <strong v-if="showPeriod">{{ microSeason.period }}</strong>
        <span v-if="showTranslation && microSeason.translation && layout === 'stacked'" lang="ja">{{ microSeason.translation }}</span>
        <span>
          {{ microSeason.name }}
          <span v-if="showTranslation && microSeason.translation && layout !== 'stacked'" lang="ja">{{ microSeason.translation }}</span>
        </span>
        <span v-if="showDates" class="k-microseasons-dates">
          {{ microSeason.startLabel }} – {{ microSeason.endLabel }}
        </span>
      </div>
    </k-box>
    <k-box v-else theme="notice" icon="alert">Microseason unavailable.</k-box>
  </k-field>
</template>

<script>
export default {
  inheritAttrs: false,
  props: {
    help: String,
    label: String,
    name: String,
    type: String,
    icon: String,
    theme: String,
    layout: String,
    showPeriod: Boolean,
    showTranslation: Boolean,
    showDates: Boolean,
    microSeason: Object
  }
};
</script>

<style scoped>
.k-microseasons-content {
  display: flex;
  flex-wrap: wrap;
  align-items: baseline;
  gap: var(--spacing-1) var(--spacing-2);
  line-height: 1.4;
  overflow-wrap: anywhere;
}
.k-microseasons-content[data-layout="stacked"] {
  flex-direction: column;
  align-items: stretch;
}
.k-microseasons-dates {
  font-size: var(--text-sm);
  opacity: 0.8;
}
</style>
