<template>
    <div class="form-group">
        <label :for="id" class="form-label">
            {{ label }}
            <span v-if="optional" class="optional">(Optional)</span>
        </label>
        <div class="file-upload-area" :class="{ 'has-files': images.length > 0 }">
            <input
                type="file"
                :id="id"
                ref="fileInput"
                @change="handleFileChange"
                multiple
                accept="image/*"
                class="file-input"
            />
            <div v-if="images.length === 0" class="upload-placeholder">
                <p class="upload-text">Click to upload or drag and drop</p>
                <p class="upload-hint">PNG, JPG, GIF up to 5MB each (max {{ maxFiles }} images)</p>
            </div>
            <div v-else class="image-preview-container">
                <div class="image-preview-grid">
                    <div v-for="(image, index) in images" :key="index" class="image-preview-item">
                        <img :src="image.preview" alt="Preview" class="preview-image" />
                        <button
                            type="button"
                            @click.stop="removeImage(index)"
                            class="remove-image-btn"
                            title="Remove image"
                        >
                            ×
                        </button>
                    </div>
                    <div v-if="images.length < maxFiles" class="image-preview-item add-more">
                        <div class="add-more-content">
                            <span class="add-more-icon">+</span>
                            <span class="add-more-text">Add More</span>
                            <span class="add-more-hint">{{ maxFiles - images.length }} remaining</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <transition name="fade">
            <p v-if="displayError" class="error-message">{{ displayError }}</p>
        </transition>
    </div>
</template>

<script>
export default {
    name: 'FileUpload',
    props: {
        id: {
            type: String,
            required: true,
        },
        label: {
            type: String,
            required: true,
        },
        modelValue: {
            type: Array,
            default: () => [],
        },
        optional: {
            type: Boolean,
            default: true,
        },
        error: {
            type: String,
            default: '',
        },
        maxFiles: {
            type: Number,
            default: 5,
        },
        maxSize: {
            type: Number,
            default: 5 * 1024 * 1024, // 5MB
        },
    },
    emits: ['update:modelValue'],
    data() {
        return {
            images: [],
            fileInput: null,
            internalError: '',
        };
    },
    computed: {
        displayError() {
            // Show prop error if provided, otherwise show internal error
            return this.error || this.internalError;
        },
    },
    watch: {
        modelValue: {
            immediate: true,
            handler(newValue) {
                this.images = newValue;
            },
        },
        // Clear internal error when prop error changes (external validation cleared)
        error(newValue) {
            if (newValue) {
                this.internalError = '';
            }
        },
    },
    methods: {
        handleFileChange(event) {
            const files = Array.from(event.target.files);
            
            // Calculate how many more images can be added
            const currentCount = this.images.length;
            const remainingSlots = this.maxFiles - currentCount;
            
            if (files.length === 0) {
                return;
            }

            // Check if adding these files would exceed the limit
            if (files.length > remainingSlots) {
                this.internalError = `You can only upload up to ${this.maxFiles} images. You currently have ${currentCount} image${currentCount !== 1 ? 's' : ''}. Please select ${remainingSlots} or fewer image${remainingSlots !== 1 ? 's' : ''}.`;
                // Reset the input
                if (this.$refs.fileInput) {
                    this.$refs.fileInput.value = '';
                }
                return;
            }

            // Validate file sizes
            const oversizedFiles = files.filter(file => file.size > this.maxSize);
            if (oversizedFiles.length > 0) {
                this.internalError = `Some files exceed the maximum size of ${(this.maxSize / (1024 * 1024)).toFixed(0)}MB. Please select smaller files.`;
                if (this.$refs.fileInput) {
                    this.$refs.fileInput.value = '';
                }
                return;
            }

            // Validate file types
            const invalidFiles = files.filter(file => !file.type.startsWith('image/'));
            if (invalidFiles.length > 0) {
                this.internalError = 'Please select only image files (PNG, JPG, GIF, etc.).';
                if (this.$refs.fileInput) {
                    this.$refs.fileInput.value = '';
                }
                return;
            }

            // Clear any previous internal errors
            this.internalError = '';

            // Process valid files and add them to existing images
            const promises = files.map(file => {
                return new Promise((resolve) => {
                    const reader = new FileReader();
                    reader.onload = (e) => {
                        resolve({
                            file: file,
                            preview: e.target.result,
                        });
                    };
                    reader.onerror = () => {
                        resolve(null);
                    };
                    reader.readAsDataURL(file);
                });
            });

            Promise.all(promises).then((newImages) => {
                // Filter out any null values (failed reads)
                const validNewImages = newImages.filter(img => img !== null);
                
                // Combine with existing images
                const combinedImages = [...this.images, ...validNewImages];
                
                // Ensure we don't exceed maxFiles (safety check)
                const finalImages = combinedImages.slice(0, this.maxFiles);
                
                this.images = finalImages;
                this.$emit('update:modelValue', finalImages);
                
                // Reset the input so the same file can be selected again if needed
                if (this.$refs.fileInput) {
                    this.$refs.fileInput.value = '';
                }
            });
        },
        removeImage(index) {
            this.images.splice(index, 1);
            this.$emit('update:modelValue', this.images);
            // Clear internal error when removing images
            this.internalError = '';
            // Reset input to allow re-selecting files
            if (this.$refs.fileInput) {
                this.$refs.fileInput.value = '';
            }
        },
    },
};
</script>

<style scoped src="../styles/components.css"></style>

