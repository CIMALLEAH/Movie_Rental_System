import { ref, computed, onMounted } from 'vue';

export function useTheme() {
    const theme = ref('dark');
    const isDark = computed(() => theme.value === 'dark');

    const setTheme = (value) => {
        theme.value = value;
        if (typeof document !== 'undefined') {
            document.documentElement.classList.toggle('dark', value === 'dark');
        }
        if (typeof localStorage !== 'undefined') {
            localStorage.setItem('theme', value);
        }
    };

    const toggleTheme = () => {
        setTheme(isDark.value ? 'light' : 'dark');
    };

    onMounted(() => {
        if (typeof localStorage !== 'undefined') {
            const stored = localStorage.getItem('theme');
            setTheme(stored === 'light' ? 'light' : 'dark');
        } else {
            setTheme('dark');
        }
    });

    return { theme, isDark, toggleTheme, setTheme };
}
