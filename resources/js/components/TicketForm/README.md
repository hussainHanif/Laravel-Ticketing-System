# TicketForm Component Structure

This directory contains a modular, component-based implementation of the ticket form.

## Directory Structure

```
TicketForm/
├── TicketForm.vue          # Main container component
├── components/             # Reusable form components
│   ├── FormInput.vue
│   ├── FormTextarea.vue
│   ├── FormSelect.vue
│   ├── RadioGroup.vue
│   ├── FileUpload.vue
│   └── Alert.vue
├── composables/            # Composition API logic
│   └── useTicketForm.js
└── styles/                 # Separated stylesheets
    ├── ticket-form.css     # Main layout styles
    └── components.css      # Component-specific styles
```

## Components

### FormInput
Reusable text input component with validation support.

**Props:**
- `id` (required): Input ID
- `label` (required): Label text
- `modelValue` (v-model): Input value
- `type`: Input type (default: 'text')
- `placeholder`: Placeholder text
- `required`: Boolean for required field
- `optional`: Boolean for optional field indicator
- `error`: Error message string

### FormTextarea
Textarea component with character count support.

**Props:**
- `id`, `label`, `modelValue`, `placeholder`, `required`, `error` (same as FormInput)
- `helpText`: Help text below textarea
- `minlength`: Minimum character length
- `rows`: Number of rows (default: 5)
- `showCharCount`: Show character counter (default: false)

### FormSelect
Dropdown select component.

**Props:**
- `id`, `label`, `modelValue`, `required`, `error` (same as FormInput)
- `options`: Array of `{value, label}` objects
- `placeholder`: Placeholder text (default: 'Please select...')

### RadioGroup
Radio button group component.

**Props:**
- `label`, `modelValue`, `required`, `error` (same as FormInput)
- `options`: Array of `{value, label}` objects
- `@change`: Event emitted when selection changes

### FileUpload
File upload component with image preview.

**Props:**
- `id`, `label`, `modelValue`, `optional`, `error` (same as FormInput)
- `maxFiles`: Maximum number of files (default: 5)
- `maxSize`: Maximum file size in bytes (default: 5MB)

### Alert
Alert/notification component.

**Props:**
- `message`: Alert message text
- `type`: Alert type ('success', 'error', 'warning', 'info')
- `title`: Alert title (optional, auto-generated if not provided)

## Composables

### useTicketForm
Composition API composable containing all form logic.

**Returns:**
- `form`: Reactive form object
- `errors`: Reactive errors object
- `items`: Ref for dropdown items
- `selectedImages`: Ref for uploaded images
- `loading`: Ref for loading state
- `successMessage`: Ref for success message
- `errorMessage`: Ref for error message
- `projectType`, `donationType`: Constants
- `loadItems(type)`: Function to load projects/donations
- `submitForm()`: Function to submit the form

## Benefits of This Structure

1. **Modularity**: Each component has a single responsibility
2. **Reusability**: Components can be used in other forms
3. **Maintainability**: Easier to locate and fix issues
4. **Testability**: Components can be tested in isolation
5. **Separation of Concerns**: Logic, presentation, and styling are separated
6. **Scalability**: Easy to add new components or features

