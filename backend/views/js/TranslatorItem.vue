<template>
  <a-spin
      tip='Loading Translator'
      v-if='translator === null'
  >
  </a-spin>
  <a-card
      hoverable
      style='width: 60%'
      v-else
  >
    <template
        class='ant-card-actions'
        #actions
    >
      <a-button
          @click='showAllTranslators'
          type='primary'
          style='margin-right: 5px'
          ghost
      >
        Home
      </a-button>
      <a-button
          @click='showEditTranslatorForm'
          style='margin-right: 5px'
      >
        Edit
      </a-button>
      <a-popconfirm
          title='Delete translator? This action cannot be undone'
          @confirm='deleteTranslator'
          okText='Delete'
          okType='danger'
      >
        <template #icon>
          <WarningOutlined style='color: red'/>
        </template>
        <a-button danger>
          Delete
        </a-button>
      </a-popconfirm>
    </template>
    <a-card-meta
        :title='translator.first_name'
        :description='translator.first_name'
    >
    </a-card-meta>
    <a-row style='margin-top: 50px'>
      <a-col :span='6'>
        <a-statistic
            title='First name'
            groupSeparator=''
            :value='translator.first_name'
            style='margin-right: 50px'
        />
      </a-col>
      <a-col :span='6'>
        <a-statistic
            title='Last name'
            groupSeparator=''
            :value='translator.last_name'
            style='margin-right: 50px'
        />
      </a-col>
      <a-col :span='6'>
        <a-statistic
            title='Availability'
            :value='translator.is_part_time'
            groupSeparator=''
        />
      </a-col>
    </a-row>
  </a-card>
</template>
<script>
import api from './api.js';
import {
  EditOutlined,
  ArrowLeftOutlined,
  WarningOutlined,
  DeleteOutlined
} from '@ant-design/icons-vue';

export default {
  props: ['translatorId'],
  data() {
    return {
      translator: null
    }
  },
  components: {
    EditOutlined,
    ArrowLeftOutlined,
    WarningOutlined,
    DeleteOutlined
  },
  methods: {
    async loadTranslator() {
      this.translator = await api.helpGet(`translators/${this.translatorId}`);
    },
    showAllTranslators() {
      this.$router.push({name: 'translators'});
    },
    showEditTranslatorForm() {
      this.$router.push({name: 'translator-form', params: {translatorId: this.translatorId}});
    },
    async deleteTranslator() {
      await api.helpDelete(`translators/${this.translatorId}`);
      this.showAllTranslators();
    }
  },
  async mounted() {
    await this.loadTranslator();
  }
};
</script>