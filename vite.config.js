import {defineConfig} from 'vite'
import react from '@vitejs/plugin-react'
import {existsSync} from 'node:fs'

// Prefer a locally installed copy when building for offline use.
const local = existsSync(new URL('./node_modules/three/build/three.module.js',import.meta.url))
export default defineConfig({
  plugins:[react()],
  base:'./',
  server:{fs:{deny:['**/.env','**/.env.*','**/*.{crt,pem}','**/.git/**','**/backend/**']}},
  resolve:{alias:local ? {} : {'three':'https://cdn.jsdelivr.net/npm/three@0.180.0/build/three.module.js'}},
  optimizeDeps:{exclude:local ? [] : ['three']}
})
