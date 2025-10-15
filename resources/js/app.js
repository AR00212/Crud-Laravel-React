import './bootstrap';
import "bootstrap/dist/css/bootstrap.min.css";
import "toastr/build/toastr.css";
import ReactDOM from "react-dom/client";
import App from "./App";
import React from 'react';
import { createRoot } from 'react-dom/client';
import App from './App';

createRoot(document.getElementById('app')).render(<App />);

ReactDOM.createRoot(document.getElementById("app")).render(<App />);