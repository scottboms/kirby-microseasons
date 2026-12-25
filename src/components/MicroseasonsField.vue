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
      <div class="k-microseasons-list">
        <div v-for="{ position, season } in rows" :key="position">
          <div v-if="rows.length > 1" class="k-microseasons-caption">{{ position }}</div>
          <div class="k-microseasons-content" :data-layout="layout">
            <strong v-if="showNumber || showPeriod">
              <span v-if="showNumber">#{{ season.number }}</span>
              <span v-if="showPeriod">{{ season.period }}</span>
            </strong>
            <span v-if="showTranslation && season.translation && layout === 'stacked'" lang="ja">{{ season.translation }}</span>
            <span>
              {{ season.name }}
              <span v-if="showTranslation && season.translation && layout !== 'stacked'" lang="ja">{{ season.translation }}</span>
            </span>
            <span v-if="showDates" class="k-microseasons-caption">
              {{ season.startLabel }} – {{ season.endLabel }}
            </span>
          </div>
          <label v-if="position === 'Current' && showProgress && progress" class="k-microseasons-progress">
            <progress :value="progress.day" :max="progress.total"></progress>
            <span>Day {{ progress.day }} of {{ progress.total }}</span>
          </label>
        </div>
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
    showNumber: Boolean,
    showProgress: Boolean,
    progress: Object,
    previousSeason: Object,
    microSeason: Object,
    nextSeason: Object
  },
  computed: {
    rows() {
      return [
        { position: "Previous", season: this.previousSeason },
        { position: "Current", season: this.microSeason },
        { position: "Next", season: this.nextSeason }
      ].filter(row => row.season);
    }
  }
};
</script>

<style scoped>
.k-microseasons-list {
  flex: 1;
  min-width: 0;
  display: grid;
  gap: var(--spacing-3);
}
.k-microseasons-progress {
  display: flex;
  align-items: center;
  gap: var(--spacing-2);
  margin-top: var(--spacing-1);
  font-size: var(--text-sm);
  font-variant-numeric: tabular-nums;
}
.k-microseasons-progress progress {
  flex: 1;
  min-width: 0;
  width: 0;
  height: var(--spacing-2);
  accent-color: currentColor;
}
.k-microseasons-content {
  display: flex;
  flex-wrap: wrap;
  align-items: baseline;
  gap: var(--spacing-1) var(--spacing-2);
  line-height: 1.4;
  overflow-wrap: anywhere;
}
.k-microseasons-content > strong > span + span {
  margin-inline-start: var(--spacing-1);
}
.k-microseasons-content[data-layout="stacked"] {
  flex-direction: column;
  align-items: stretch;
}
.k-microseasons-caption {
  font-size: var(--text-sm);
  opacity: 0.8;
}
</style>
