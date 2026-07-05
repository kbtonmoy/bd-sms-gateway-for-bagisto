<div class="mb-4 last:mb-0">
    <label class="mb-1.5 block text-xs font-medium text-gray-800 dark:text-white">
        @lang('textify::app.admin.configuration.general.test-send')
    </label>

    <v-textify-test
        url="{{ route('admin.textify.test') }}"
    ></v-textify-test>
</div>

@pushOnce('scripts')
    <script
        type="text/x-template"
        id="v-textify-test-template"
    >
        <div class="flex flex-col gap-2">
            <div class="flex flex-col gap-2 md:flex-row md:items-start">
                <input
                    type="text"
                    v-model="to"
                    placeholder="@lang('textify::app.admin.configuration.test.phone-placeholder')"
                    class="w-full rounded-md border border-gray-200 px-3 py-2 text-sm text-gray-600 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300 md:max-w-[220px]"
                />

                <input
                    type="text"
                    v-model="message"
                    placeholder="@lang('textify::app.admin.configuration.test.message-placeholder')"
                    class="w-full rounded-md border border-gray-200 px-3 py-2 text-sm text-gray-600 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300"
                />

                <button
                    type="button"
                    @click="send"
                    :disabled="isSending || ! to || ! message"
                    class="primary-button whitespace-nowrap"
                >
                    <span v-text="isSending ? sendingLabel : sendLabel"></span>
                </button>
            </div>

            <p class="text-xs text-gray-500 dark:text-gray-400">
                @lang('textify::app.admin.configuration.test.info')
            </p>
        </div>
    </script>

    <script type="module">
        app.component('v-textify-test', {
            template: '#v-textify-test-template',

            props: ['url'],

            data() {
                return {
                    to: '',

                    message: "@lang('textify::app.admin.configuration.test.default-message')",

                    isSending: false,

                    sendLabel: "@lang('textify::app.admin.configuration.test.send-button')",

                    sendingLabel: "@lang('textify::app.admin.configuration.test.sending')",
                };
            },

            methods: {
                send() {
                    if (! this.to || ! this.message) {
                        return;
                    }

                    this.isSending = true;

                    this.$axios.post(this.url, {
                            to: this.to,
                            message: this.message,
                        })
                        .then((response) => {
                            this.isSending = false;

                            this.$emitter.emit('add-flash', {
                                type: 'success',
                                message: response.data.message,
                            });
                        })
                        .catch((error) => {
                            this.isSending = false;

                            this.$emitter.emit('add-flash', {
                                type: 'error',
                                message: error.response?.data?.message
                                    ?? "@lang('textify::app.admin.configuration.test.unknown-error')",
                            });
                        });
                },
            },
        });
    </script>
@endPushOnce
