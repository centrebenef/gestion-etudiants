import DashboardController from './DashboardController'
import StudentController from './StudentController'
import Settings from './Settings'
const Controllers = {
    DashboardController: Object.assign(DashboardController, DashboardController),
StudentController: Object.assign(StudentController, StudentController),
Settings: Object.assign(Settings, Settings),
}

export default Controllers