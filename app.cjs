const { spawn } = require('node:child_process');
const path = require('node:path');

const tsxBin = path.join(__dirname, 'node_modules', '.bin', 'tsx');
const child = spawn(tsxBin, ['server.ts'], {
  cwd: __dirname,
  stdio: 'inherit',
  env: process.env,
});

child.on('exit', (code) => {
  process.exit(code ?? 1);
});