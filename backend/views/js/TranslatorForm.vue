<template>
  <a-card
      hoverable
      style='width: 100%'
      :loading='loading'
  >
    <a-form
        :model='translator'
        :label-col='labelCol'
        :wrapper-col='wrapperCol'
        :rules='rules'
    >
      <a-form-item
          label='Translator first name'
          v-bind='validationErrors.title'
      >
        <a-input
            v-model:value='translator.first_name'
        />
      </a-form-item>
      <a-form-item
          label='Translator last name'
          v-bind='validationErrors.last_name'
      >
        <a-input
            v-model:value='translator.last_name'
        />
      </a-form-item>
      <a-form-item
          label='Translator available for holiday'
          v-bind='validationErrors.is_part_time'
      >
        <a-input
            v-model:value='translator.is_part_time'
        />
      </a-form-item>
      <a-form-item
          :wrapper-col='{ span: 14, offset: 4 }'
      >
        <a-button
            size='large'
            type='primary'
            @click='handleSubmit'
        >
          {{ isEdit ? 'Update' : 'Create' }}
        </a-button>
        <a-button
            size='large'
            style='margin-left: 10px'
            @click='resetFields'
            v-if='!isEdit'
        >
          Reset
        </a-button>
        <a-button
            size='large'
            style='margin-left: 10px'
            @click='showAllTranslators'
            danger
        >
          Cancel
        </a-button>
      </a-form-item>
    </a-form>
  </a-card>
</template>
<script>
import api from './api.js';
import {Form} from 'ant-design-vue';
import {reactive} from 'vue';
import {useRouter} from 'vue-router'

const {useForm} = Form;

export default {

  setup(props) {
    let translator = reactive({
      first_name: '',
      last_name: '',
      is_part_time: '',
    });

    const rules = reactive({
      first_name: [
        {
          required: true,
          message: 'Please provide translator first name',
          trigger: 'blur'
        },
      ],
      last_name: [
        {
          required: true,
          message: 'Please provide translator last name',
          trigger: 'blur'
        },
      ],
      is_part_time: [
        {
          required: true,
          message: 'Please provide translator availability',
          trigger: 'blur'
        },
      ],
    });

    const {
      resetFields,
      validate,
      validateInfos: validationErrors
    } = useForm(translator, rules);

    const router = useRouter();

    const handleSubmit = () => {
      validate()
          .then(
              async () => {
                const {translatorId} = props;
                const updatedTranslator = !!translatorId ?
                    await api.helpPatch(`translator/${translatorId}`, translator) :
                    await api.helpPost('translator', translator);
                Object.assign(translator, updatedTranslator);
                router.push({name: 'translator-item', params: {translatorId: translator.id}});
              }
          )
          .catch(() => {});
    }

    return {
      resetFields,
      validationErrors,
      translator,
      handleSubmit,
      rules
    };
  },
  props: ['translatorId'],
  data() {
    return {
      isEdit: !!this.translatorId,
      loading: !!this.translatorId,
      labelCol: {span: 4},
      wrapperCol: {span: 14},
    }
  },
  methods: {
    async loadTranslator() {
      Object.assign(this.translator, await api.helpGet(`translator/${this.translatorId}`));
      this.loading = false;
    },
    showAllTranslators() {
      this.$router.push({name: 'translators'});
    },
  },
  async mounted() {
    if (this.isEdit) {
      await this.loadTranslator();
    }
  }
};
</script>