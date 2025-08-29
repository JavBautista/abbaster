<template>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">Vue 3 Example Component</div>

                    <div class="card-body">
                        <p>🎉 ¡Soy un componente Vue 3 funcionando!</p>
                        <p>Counter: {{ count }}</p>
                        <button @click="increment" class="btn btn-primary">
                            Incrementar
                        </button>
                        <p class="mt-3">{{ message }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import { ref, onMounted } from 'vue'

export default {
    name: 'ExampleComponent',
    setup() {
        const count = ref(0)
        const message = ref('Vue 3 Composition API funcionando correctamente en Laravel 12!')

        const increment = () => {
            count.value++
        }

        onMounted(() => {
            console.log('Vue 3 Component mounted.')
        })

        return {
            count,
            message,
            increment
        }
    }
}
</script>

<style scoped>
.card {
    margin-top: 2rem;
}
</style>
