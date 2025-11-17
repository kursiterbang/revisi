import { createBrowserRouter, Navigate } from "react-router-dom";
import Login from "./views/Login.jsx";
import SignUp from "./views/signup.jsx";
import NotFound from "./views/NotFound.jsx";

export default createBrowserRouter([
{
    path: "/",
    element: <Navigate to="/login" />,
},
{
    path: "/login",
    element: <Login />,
},
{
    path: "/signup",
    element: <SignUp />,
},
{
    path: "*",
    element: <NotFound />,
},
]);
