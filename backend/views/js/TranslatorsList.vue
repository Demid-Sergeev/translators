<template>
  <a-button
      type='primary'
      style='margin-bottom: 8px'
      @click='showAddTranslatorForm'
  >
    Add Translator
  </a-button>
  <a-table
      :dataSource='translators'
      :columns='columns'
      rowKey='id'
      bordered
  >
    <template #action='{ record }'>
      <div>
        <a-button
            type='primary'
            @click='showTranslator(record.id)'
            style='margin-right: 5px'
            ghost
        >
          View
        </a-button>
        <a-button
            @click='showEditTranslatorForm(record.id)'
            style='margin-right: 5px'
        >
          Edit
        </a-button>
        <a-popconfirm
            title='Delete translator? This action cannot be undone'
            @confirm='deleteTranslator(record.id)'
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
      </div>
    </template>
  </a-table>
</template>
<script>
import api from './api.js';
import {
  PlusOutlined,
  EyeOutlined,
  EditOutlined,
  DeleteOutlined,
  WarningOutlined
} from '@ant-design/icons-vue';

export default {
  components: {
    PlusOutlined,
    EditOutlined,
    EyeOutlined,
    DeleteOutlined,
    WarningOutlined
  },
  data() {
    return {
      translators: [],
      columns: [
        {
          title: 'First Name',
          dataIndex: 'first_name',
          key: 'first_name'
        },
        {
          title: 'Last Name',
          dataIndex: 'last_name',
          key: 'last_name',
        },
        {
          title: 'Available for holiday',
          dataIndex: 'is_part_time',
          key: 'is_part_time',
        },
        {
          title: 'Action',
          key: 'action',
          slots: {customRender: 'action'},
        },
      ]
    };
  },
  methods: {
    async deleteTranslator(translatorId) {
      await api.helpDelete(`translators/${translatorId}`);
      this.translators = this.translators.filter(({id}) => id !== translatorId);
    },
    showTranslator(translatorId) {
      this.$router.push({name: 'translator-item', params: {translatorId}});
    },
    showAddTranslatorForm() {
      this.$router.push('/translators/add');
    },
    showEditTranslatorForm(translatorId) {
      this.$router.push({name: 'translator-form', params: {translatorId}});
    }
  },
  async mounted() {
    this.translators = await api.helpGet('translators');
  }
};
</script>